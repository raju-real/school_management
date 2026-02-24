<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\StudentExam;
use App\Models\StudentResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    public function generateIndex()
    {
        return view('exams.result_generate_index');
    }

    public function generateProcess(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $exam_id = $request->exam_id;
        $class_id = $request->class_id;
        $section_id = $request->section_id;

        $studentExams = StudentExam::with(['papers.subject', 'marks'])
            ->where('exam_id', $exam_id)
            ->where('class_id', $class_id)
            ->where('section_id', $section_id)
            ->get();

        if ($studentExams->isEmpty()) {
            return back()->with(errorMessage('No form fill up candidates found for this selection.'));
        }

        $errors = [];
        $processed = 0;

        DB::beginTransaction();
        try {
            foreach ($studentExams as $stExam) {
                $totalPapers = $stExam->papers->count();
                $totalMarksEntered = $stExam->marks->count();

                if ($totalPapers == 0) continue; // No papers registered
                
                if ($totalMarksEntered < $totalPapers) {
                    $errors[] = "Missing marks for student ID: {$stExam->student->student_id} ({$stExam->student_roll}). " . ($totalPapers - $totalMarksEntered) . " subjects pending.";
                    continue; // Skip generation for this student
                }

                // Process Grade
                $totalSubjectMarks = 0;
                $sumGradePts = 0;
                $isFailed = false;
                $isAbsent = false;

                foreach ($stExam->marks as $mark) {
                    // Check if absent
                    if ($mark->is_absent) {
                        $isAbsent = true;
                        $isFailed = true;
                        break; 
                    }

                    $totalSubjectMarks += $mark->marks;
                    
                    // Simple BD Grading based on % of full marks
                    // For now mapping out of 100 percentage
                    $subject = $mark->subject;
                    if ($subject) {
                        $percent = $subject->full_marks > 0 ? ($mark->marks / $subject->full_marks) * 100 : 0;
                        
                        if ($percent >= 80) { $gp = 5.00; }
                        elseif ($percent >= 70) { $gp = 4.00; }
                        elseif ($percent >= 60) { $gp = 3.50; }
                        elseif ($percent >= 50) { $gp = 3.00; }
                        elseif ($percent >= 40) { $gp = 2.00; }
                        elseif ($percent >= 33) { $gp = 1.00; }
                        else { $gp = 0.00; }

                        if ($gp == 0.00) {
                            $isFailed = true;
                        }
                        
                        $sumGradePts += $gp;
                    }
                }

                if ($isAbsent) {
                    $gpa = 0.00;
                    $gradePoint = 'F (AB)';
                } elseif ($isFailed) {
                    $gpa = 0.00;
                    $gradePoint = 'F';
                } else {
                    $gpa = number_format($sumGradePts / $totalPapers, 2);
                    if ($gpa >= 5.00) { $gradePoint = 'A+'; }
                    elseif ($gpa >= 4.00) { $gradePoint = 'A'; }
                    elseif ($gpa >= 3.50) { $gradePoint = 'A-'; }
                    elseif ($gpa >= 3.00) { $gradePoint = 'B'; }
                    elseif ($gpa >= 2.00) { $gradePoint = 'C'; }
                    elseif ($gpa >= 1.00) { $gradePoint = 'D'; }
                    else { $gradePoint = 'F'; }
                }

                // Save Result
                StudentResult::updateOrCreate(
                    ['student_exam_id' => $stExam->id],
                    [
                        'total_marks' => $totalSubjectMarks,
                        'grade_point' => $gradePoint,
                        'gpa' => $gpa,
                        'is_published' => true,
                        'remarks' => $isFailed ? 'Failed' : 'Passed',
                    ]
                );
                
                $processed++;
            }

            if (count($errors) > 0 && $processed == 0) {
                DB::rollBack();
                $errStr = implode("<br>", array_slice($errors, 0, 5)) . (count($errors) > 5 ? "<br>...and more" : "");
                return back()->with(errorMessage('Result generation aborted: <br>' . $errStr));
            }

            DB::commit();

            $msg = "Generated $processed results successfully.";
            if (count($errors) > 0) {
                $msg .= " Some students were skipped due to missing marks.";
            }

            return back()->with(successMessage($msg));

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(errorMessage('Failed to generate results: ' . $e->getMessage()));
        }
    }

    private function getGradePoint($percent)
    {
        if ($percent >= 80) return 5.00;
        if ($percent >= 70) return 4.00;
        if ($percent >= 60) return 3.50;
        if ($percent >= 50) return 3.00;
        if ($percent >= 40) return 2.00;
        if ($percent >= 33) return 1.00;
        return 0.00;
    }

    private function getLetterGrade($gpa)
    {
        if ($gpa >= 5.00) return 'A+';
        if ($gpa >= 4.00) return 'A';
        if ($gpa >= 3.50) return 'A-';
        if ($gpa >= 3.00) return 'B';
        if ($gpa >= 2.00) return 'C';
        if ($gpa >= 1.00) return 'D';
        return 'F';
    }
}

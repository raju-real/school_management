<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\StudentExam;
use App\Models\StudentExamSubject;
use App\Models\StudentResult;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarkController extends Controller
{
    public function entryIndex()
    {
        return view('exams.marks_entry_index');
    }

    public function entryFetch(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        $exam = Exam::findOrFail($request->exam_id);
        $class = SchoolClass::findOrFail($request->class_id);
        $section = Section::findOrFail($request->section_id);
        $subject = Subject::findOrFail($request->subject_id);

        // Get students who have filled up form for this exam, class, section AND selected this subject (if it's per_paper, otherwise all who are in form fillup)
        $studentExams = StudentExam::with(['student', 'marks' => function($q) use ($subject) {
                $q->where('subject_id', $subject->id);
            }])
            ->where('exam_id', $exam->id)
            ->where('class_id', $class->id)
            ->where('section_id', $section->id)
            ->whereHas('papers', function ($q) use ($subject) {
                $q->where('subject_id', $subject->id);
            })
            ->get();
        $teachers = Teacher::all();

        return view('exams.marks_entry_table', compact('exam', 'class', 'section', 'subject', 'studentExams', 'teachers'));
    }

    public function entryStore(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'marks' => 'required|array',
            'marks.*.student_exam_id' => 'required|exists:student_exams,id',
            'marks.*.mark' => 'nullable|numeric|min:0',
            'marks.*.is_absent' => 'nullable|boolean',
            'examinee_by' => 'required|exists:teachers,id',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->marks as $data) {
                $isAbsent = isset($data['is_absent']) && $data['is_absent'] == 1;
                $markVal = $isAbsent ? 0 : ($data['mark'] ?? 0);

                Mark::updateOrCreate(
                    [
                        'student_exam_id' => $data['student_exam_id'],
                        'subject_id' => $request->subject_id
                    ],
                    [
                        'marks' => $markVal,
                        'is_absent' => $isAbsent,
                        'examinee_by' => $request->examinee_by
                    ]
                );
            }
            DB::commit();

            return redirect()->route('marks.entry.index')
                ->with(successMessage('Marks saved successfully.'))
                ->with('refetch', [
                    'class_id'   => $request->class_id,
                    'section_id' => $request->section_id,
                    'exam_id'    => $request->exam_id,
                    'subject_id' => $request->subject_id,
                ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(errorMessage('Failed to save marks: ' . $e->getMessage()));
        }
    }

}

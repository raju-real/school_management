<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Student;
use App\Models\StudentExam;
use niklasravnsborg\LaravelPdf\Facades\Pdf;
use Illuminate\Support\Str;

class ExamController extends Controller
{
    // ==========================================
    // EXAM CRUD
    // ==========================================
    public function index()
    {
        $exams = Exam::orderBy('created_at', 'desc')->get();
        return view('exams.index', compact('exams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'fee_amount' => 'required|numeric|min:0',
            'fee_type' => 'required|in:per_student,per_paper',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        Exam::create($request->all());
        return back()->with(successMessage('Exam created successfully.'));
    }

    public function edit(Exam $exam)
    {
        return response()->json($exam);
    }

    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'name' => 'required|string',
            'fee_amount' => 'required|numeric|min:0',
            'fee_type' => 'required|in:per_student,per_paper',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $exam->update($request->all());
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Exam updated successfully.',
                'redirect' => route('exams.index')
            ]);
        }
        return back()->with(successMessage('Exam updated successfully.'));
    }

    public function destroy(Exam $exam)
    {
        if ($exam->studentExams()->exists()) {
            return back()->with(errorMessage('Cannot delete exam! Students have already form filled up for this exam.'));
        }
        $exam->delete();
        return back()->with(successMessage('Exam deleted successfully.'));
    }

    // ==========================================
    // FORM FILL UP
    // ==========================================
    public function formFillUpIndex(Request $request)
    {
        return view('exams.form_fillup_index');
    }

    public function formFillUpFetch(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'exam_id' => 'required|exists:exams,id',
        ]);

        $class = SchoolClass::findOrFail($request->class_id);
        $section = Section::findOrFail($request->section_id);
        $exam = Exam::findOrFail($request->exam_id);

        $studentsQuery = Student::where('class_id', $class->id)
            ->where('section_id', $section->id)
            ->where('status', 'Active');
            
        if ($request->filled('roll')) {
            $studentsQuery->where('roll', strval($request->roll));
        }

        $students = $studentsQuery->orderBy('roll', 'asc')->get();

        $subjects = Subject::where('class_id', $class->id)->get();
        
        // Eager load existing student exams for these students
        $studentExams = StudentExam::with('papers')->where('exam_id', $exam->id)
            ->where('class_id', $class->id)
            ->where('section_id', $section->id)
            ->get()->keyBy('student_id');

        return view('exams.form_fillup_table', compact('class', 'section', 'exam', 'students', 'subjects', 'studentExams'));
    }

    public function formFillUpStore(Request $request)
    {
        $exam = Exam::findOrFail($request->exam_id);
        $studentIds = $request->student_ids ?? [];
        
        foreach ($studentIds as $studentId) {
            $student = Student::find($studentId);
            if (!$student) continue;

            // Getting total fee based on type
            $fee = $exam->fee_amount;
            $selectedSubjects = $request->input('subjects.'.$studentId, []);
            
            if ($exam->fee_type == 'per_paper') {
                $fee = $fee * count($selectedSubjects);
            }

            $studentExam = StudentExam::updateOrCreate(
                [
                    'student_id' => $studentId, 
                    'exam_id' => $exam->id
                ],
                [
                    'class_id' => $student->class_id,
                    'section_id' => $student->section_id,
                    'student_roll' => $student->roll,
                    'total_fee' => $fee,
                ]
            );

            // Sync subjects/papers
            $studentExam->papers()->delete();
            foreach ($selectedSubjects as $subjectId) {
                $studentExam->papers()->create([
                    'subject_id' => $subjectId
                ]);
            }
        }

        return redirect()->route('exams.form-fillup.index')
            ->with(successMessage('Form Fill Up saved successfully.'))
            ->with('refetch', [
                'class_id'   => $request->class_id,
                'section_id' => $request->section_id,
                'exam_id'    => $request->exam_id,
            ]);
    }

    // ==========================================
    // ADMIT CARDS
    // ==========================================
    public function admitCardIndex()
    {
        return view('exams.admit_card_index');
    }

    public function generateAdmitCards(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $exam_id = $request->exam_id;
        $class_id = $request->class_id;
        $section_id = $request->section_id;

        $exam = Exam::findOrFail($exam_id);
        
        $studentExams = StudentExam::with(['student', 'papers.subject', 'schoolClass', 'section'])
                        ->where('exam_id', $exam_id)
                        ->where('class_id', $class_id)
                        ->where('section_id', $section_id)
                        ->get()
                        ->sortBy(function($item) {
                            return (int)$item->student_roll;
                        })
                        ->values();
                        
        if ($studentExams->isEmpty()) {
            return back()->with(errorMessage('No form fill ups found for the selected criteria.'));
        }

        $config = [
            'format'               => 'A4',
            'margin_left'          => 10,
            'margin_right'         => 10,
            'margin_top'           => 10,
            'margin_bottom'        => 10,
            'margin_header'        => 0,
            'margin_footer'        => 0,
            'orientation'          => 'P',
        ];
        
        // Minimal PDF View
        $pdf = PDF::loadView('exams.admit_card_pdf', compact('studentExams', 'exam'), [], $config);
        
        return $pdf->stream('admit_cards.pdf');
    }

    // ==========================================
    // ATTENDANCE SHEETS
    // ==========================================
    public function attendanceSheetIndex()
    {
        return view('exams.attendance_sheet_index');
    }

    public function generateAttendanceSheet(Request $request)
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $exam_id = $request->exam_id;
        $class_id = $request->class_id;
        $section_id = $request->section_id;

        $exam = Exam::findOrFail($exam_id);
        
        $studentExams = StudentExam::with(['student', 'papers.subject', 'schoolClass', 'section'])
                        ->where('exam_id', $exam_id)
                        ->where('class_id', $class_id)
                        ->where('section_id', $section_id)
                        ->get()
                        ->sortBy(function($item) {
                            return (int)$item->student_roll;
                        })
                        ->values();
                        
        if ($studentExams->isEmpty()) {
            return back()->with(errorMessage('No form fill ups found for the selected criteria.'));
        }

        $config = [
            'format'               => 'A4',
            'margin_left'          => 10,
            'margin_right'         => 10,
            'margin_top'           => 10,
            'margin_bottom'        => 10,
            'margin_header'        => 0,
            'margin_footer'        => 0,
            'orientation'          => 'P',
        ];
        
        $pdf = PDF::loadView('exams.attendance_sheet_pdf', compact('studentExams', 'exam'), [], $config);
        
        return $pdf->stream('attendance_sheet.pdf');
    }

    // ==========================================
    // COLLECT EXAM FEES
    // ==========================================
    public function collectFeeIndex(Request $request)
    {
        $student_id = $request->get('student_id');
        $studentDetails = null;
        $pendingExams = collect();
        $paidExams = collect();

        if ($student_id) {
            $studentDetails = \App\Models\Student::where('student_id', $student_id)->first();
            if ($studentDetails) {
                $allExams = StudentExam::with(['exam', 'papers'])
                    ->where('student_id', $studentDetails->id)
                    ->get();
                
                $pendingExams = $allExams->where('payment_status', 'unpaid');
                $paidExams = $allExams->where('payment_status', 'paid');
            } else {
                return redirect()->route('exams.collect-fee.index')->with(errorMessage('Student not found.'));
            }
        }

        return view('exams.collect_fee', compact('studentDetails', 'pendingExams', 'paidExams', 'student_id'));
    }

    public function collectFeePay(Request $request)
    {
        $request->validate([
            'student_exam_id' => 'required|exists:student_exams,id',
            'extra_fee' => 'nullable|numeric|min:0',
        ]);

        $studentExam = StudentExam::findOrFail($request->student_exam_id);
        
        if ($studentExam->payment_status === 'paid') {
            return back()->with(errorMessage('Fee already paid for this exam.'));
        }

        $extra_fee = $request->extra_fee ?? 0;
        $total_payable = $studentExam->total_fee + $extra_fee;
        
        $studentExam->extra_fee = $extra_fee;
        $studentExam->paid_amount = $total_payable;
        $studentExam->payment_status = 'paid';
        $studentExam->payment_date = now()->format('Y-m-d');
        
        // Generate 10-digit unique transaction ID
        do {
            $trans_id = strtoupper(Str::random(10));
        } while (StudentExam::where('transaction_id', $trans_id)->exists());
        
        $studentExam->transaction_id = $trans_id;
        $studentExam->save();

        return back()->with(successMessage('Payment successful. Transaction ID: ' . $trans_id));
    }

    // ==========================================
    // FORM FILL UP REPORT
    // ==========================================
    public function formFillUpReportIndex()
    {
        return view('exams.form_fillup_report_index');
    }

    public function formFillUpReportFetch(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
            'exam_id' => 'required|exists:exams,id',
        ]);

        $class = SchoolClass::findOrFail($request->class_id);
        $section = Section::findOrFail($request->section_id);
        $exam = Exam::findOrFail($request->exam_id);

        // Fetch students who have filled up the form
        $studentExams = StudentExam::with(['student', 'papers.subject'])
            ->where('exam_id', $exam->id)
            ->where('class_id', $class->id)
            ->where('section_id', $section->id)
            ->get()
            ->sortBy(function($item) {
                return (int)$item->student_roll;
            })
            ->values();

        return view('exams.form_fillup_report', compact('class', 'section', 'exam', 'studentExams'));
    }
}

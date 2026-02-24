<?php

namespace App\Http\Controllers;

use App\Models\FeeType;
use App\Models\FeeCollection;
use App\Models\Student;
use App\Models\StudentExam;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FeeController extends Controller
{
    // ==========================================
    // FEE TYPES MANAGEMENT
    // ==========================================
    public function typeIndex()
    {
        $feeTypes = FeeType::latest()->get();
        return view('fees.type_index', compact('feeTypes'));
    }

    public function typeStore(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'default_amount' => 'nullable|numeric|min:0',
        ]);
        FeeType::create([
            'name'           => $request->name,
            'description'    => $request->description,
            'default_amount' => $request->default_amount ?? 0,
            'is_active'      => true,
        ]);
        return back()->with(successMessage('Fee Type created successfully.'));
    }

    public function typeUpdate(Request $request, FeeType $feeType)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'default_amount' => 'nullable|numeric|min:0',
        ]);
        $feeType->update($request->only('name', 'description', 'default_amount', 'is_active'));
        return back()->with(successMessage('Fee Type updated.'));
    }

    public function typeDestroy(FeeType $feeType)
    {
        $feeType->delete();
        return back()->with(deleteMessage());
    }

    // ==========================================
    // FEE COLLECTION
    // ==========================================
    public function collectIndex(Request $request)
    {
        $studentDetails = null;
        $collections    = collect();
        $feeTypes       = FeeType::where('is_active', true)->get();
        $student_id     = $request->student_id;
        $class_id       = $request->class_id;
        $section_id     = $request->section_id;
        $roll           = $request->roll;

        if ($student_id || ($class_id && $section_id && $roll)) {
            $query = Student::with(['schoolClass', 'section']);

            if ($student_id) {
                $query->where('student_id', $student_id);
            } elseif ($class_id && $section_id && $roll) {
                $query->where('class_id', $class_id)
                      ->where('section_id', $section_id)
                      ->where('roll', $roll);
            }

            $studentDetails = $query->first();

            if (!$studentDetails) {
                return back()->with(errorMessage('Student not found. Please check the ID or Class/Roll combination.'));
            }

            $collections = FeeCollection::with(['feeType'])
                ->where('student_id', $studentDetails->id)
                ->latest()
                ->get();
        }

        return view('fees.collect', compact('studentDetails', 'collections', 'feeTypes', 'student_id', 'class_id', 'section_id', 'roll'));
    }

    public function collectStore(Request $request)
    {
        $request->validate([
            'student_id'      => 'required|exists:students,id',
            'fee_type_id'     => 'required|exists:fee_types,id',
            'amount'          => 'required|numeric|min:0',
            'extra_amount'    => 'nullable|numeric|min:0',
            'waiver'          => 'nullable|numeric|min:0',
            'payment_status'  => 'required|in:paid,due',
            'collection_date' => 'required|date',
            'note'            => 'nullable|string',
        ]);

        // Generate unique 10-char transaction ID
        $trans_id = null;
        if ($request->payment_status === 'paid') {
            do {
                $trans_id = strtoupper(Str::random(10));
            } while (FeeCollection::where('transaction_id', $trans_id)->exists());
        }

        FeeCollection::create([
            'student_id'      => $request->student_id,
            'fee_type_id'     => $request->fee_type_id,
            'student_exam_id' => $request->student_exam_id ?? null,
            'transaction_id'  => $trans_id,
            'amount'          => $request->amount,
            'extra_amount'    => $request->extra_amount ?? 0,
            'waiver'          => $request->waiver ?? 0,
            'payment_status'  => $request->payment_status,
            'collection_date' => Carbon::parse($request->collection_date)->format('Y-m-d'),
            'academic_year'   => $request->academic_year,
            'note'            => $request->note,
            'collected_by'    => auth()->id(),
        ]);

        $msg = $request->payment_status === 'paid'
            ? 'Fee collected. Transaction ID: ' . $trans_id
            : 'Fee entry saved as Due.';

        return redirect()->route('fees.collect.index', ['student_id' => Student::find($request->student_id)->student_id])
            ->with(successMessage($msg));
    }

    // ==========================================
    // FEE COLLECTION REPORT
    // ==========================================
    public function reportIndex(Request $request)
    {
        $collections = collect();
        $feeTypes    = FeeType::where('is_active', true)->get();
        $from        = $request->from_date;
        $to          = $request->to_date;
        $total       = 0;

        if ($from && $to) {
            // flat_datepicker outputs Y-m-d — parse safely
            try {
                $fromDate = Carbon::parse($from)->format('Y-m-d');
                $toDate   = Carbon::parse($to)->format('Y-m-d');
            } catch (\Exception $e) {
                $fromDate = $from;
                $toDate   = $to;
            }

            $query = FeeCollection::with(['student.schoolClass', 'student.section', 'feeType'])
                ->whereBetween('collection_date', [$fromDate, $toDate]);

            if ($request->fee_type_id) {
                $query->where('fee_type_id', $request->fee_type_id);
            }
            if ($request->payment_status) {
                $query->where('payment_status', $request->payment_status);
            }

            $collections = $query->orderBy('collection_date', 'asc')->get();
            $total = $collections->where('payment_status', 'paid')->sum(fn($c) => $c->amount + $c->extra_amount);
        }

        return view('fees.report', compact('collections', 'feeTypes', 'from', 'to', 'total'));
    }
}

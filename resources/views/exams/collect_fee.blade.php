@extends('layouts.app')
@section('title', 'Collect Exam Fee')

@section('content')
    <div class="row">
        <!-- Search Card -->
        <div class="col-md-4">
            <div class="card admin-card mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title text-primary"><i class="fas fa-search mr-2"></i> Find Student</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('exams.collect-fee.index') }}" method="GET">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Student ID</label>
                            <input type="text" name="student_id" class="form-control" value="{{ request('student_id') }}"
                                placeholder="Enter Student ID (e.g. STU2026...)" required>
                        </div>
                        <button type="submit" class="btn btn-primary-admin w-100 font-weight-bold">
                            <i class="fas fa-search mr-2"></i> Search
                        </button>
                    </form>
                </div>
            </div>

            @if ($studentDetails)
                <!-- Student Info Card -->
                <div class="card admin-card">
                    <div class="card-header bg-white">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-user-graduate mr-2"></i> Student Details
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            @if ($studentDetails->photo)
                                <img src="{{ storage_path('app/public/' . $studentDetails->photo) }}"
                                    class="rounded-circle img-fluid border p-1"
                                    style="width: 80px; height: 80px; object-fit: cover;" alt="Photo">
                            @else
                                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border"
                                    style="width: 80px; height: 80px;">
                                    <i class="fas fa-user text-secondary fa-2x"></i>
                                </div>
                            @endif
                            <h5 class="mt-2 mb-0">{{ $studentDetails->full_name }}</h5>
                            <p class="text-muted small mb-0">{{ $studentDetails->student_id }}</p>
                        </div>
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td width="40%" class="text-muted">Class</td>
                                <td class="font-weight-bold">{{ $studentDetails->schoolClass->name ?? '' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Section</td>
                                <td class="font-weight-bold">{{ $studentDetails->section->name ?? '' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Roll No</td>
                                <td class="font-weight-bold">{{ $studentDetails->roll }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Mobile</td>
                                <td class="font-weight-bold">
                                    {{ $studentDetails->father_mobile ?? $studentDetails->mother_mobile }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <!-- Payments Section -->
        <div class="col-md-8">
            @if (request()->filled('student_id'))
                @if (!$studentDetails)
                    <!-- Cannot reach here as controller redirect, just in case -->
                @else
                    <!-- Pending Fees -->
                    <div class="card admin-card mb-4 border-left-warning">
                        <div class="card-header bg-white border-bottom-0">
                            <h5 class="card-title text-warning"><i class="fas fa-exclamation-circle mr-2"></i> Pending Exam
                                Fees</h5>
                        </div>
                        <div class="card-body p-0">
                            @if ($pendingExams->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>Exam Name</th>
                                                <th>Base Fee</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($pendingExams as $pExam)
                                                <tr>
                                                    <td class="align-middle">
                                                        <strong>{{ $pExam->exam->name }}</strong><br>
                                                        <small class="text-muted">{{ $pExam->papers->count() }} Subjects
                                                            Registered</small>
                                                    </td>
                                                    <td class="align-middle font-weight-bold text-primary">
                                                        {{ number_format($pExam->total_fee, 2) }}
                                                    </td>
                                                    <td class="align-middle">
                                                        <form action="{{ route('exams.collect-fee.pay') }}" method="POST"
                                                            class="d-flex"
                                                            onsubmit="return confirm('Confirm payment for this exam?');">
                                                            @csrf
                                                            <input type="hidden" name="student_exam_id"
                                                                value="{{ $pExam->id }}">
                                                            <div class="input-group input-group-sm mr-2"
                                                                style="width: 150px;">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">Extra</span>
                                                                </div>
                                                                <input type="number" name="extra_fee" class="form-control"
                                                                    placeholder="0.00" min="0" step="0.01">
                                                            </div>
                                                            <button type="submit" class="btn btn-sm btn-success shadow-sm">
                                                                <i class="fas fa-check-circle mr-1"></i> Pay
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="p-4 text-center text-muted">
                                    <i class="fas fa-check-circle fa-3x text-success mb-3 opacity-50"></i>
                                    <h5>No Pending Exam Fees</h5>
                                    <p class="mb-0">This student has no outstanding exam fees to be collected.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Payment History / Paid Exams -->
                    <div class="card admin-card border-left-success">
                        <div class="card-header bg-white">
                            <h5 class="card-title text-success"><i class="fas fa-history mr-2"></i> Exam Payment History
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            @if ($paidExams->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>Exam Name</th>
                                                <th>Trans. ID</th>
                                                <th>Amount Paid</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($paidExams as $paid)
                                                <tr>
                                                    <td><strong>{{ $paid->exam->name }}</strong></td>
                                                    <td><span
                                                            class="badge badge-light border text-monospace">{{ $paid->transaction_id }}</span>
                                                    </td>
                                                    <td class="font-weight-bold text-success">
                                                        {{ number_format($paid->paid_amount, 2) }}
                                                        @if ($paid->extra_fee > 0)
                                                            <br><small
                                                                class="text-danger">+{{ number_format($paid->extra_fee, 2) }}
                                                                extra</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ $paid->payment_date ? \Carbon\Carbon::parse($paid->payment_date)->format('d M, Y') : 'N/A' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="p-4 text-center text-muted">
                                    <p class="mb-0">No past exam payments found.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                @endif
            @else
                <!-- Initial State Empty State -->
                <div class="card border-0 shadow-none bg-transparent h-100 d-flex align-items-center justify-content-center"
                    style="min-height: 300px;">
                    <div class="text-center text-muted">
                        <i class="fas fa-search-dollar fa-4x mb-3 opacity-25"></i>
                        <h4>Search Student to Collect Fee</h4>
                        <p>Enter a Student ID on the left to view pending and paid exam fees.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

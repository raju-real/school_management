@extends('exams.form_fillup_report_index')

@section('report_content')
    <div class="card shadow-none border mt-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">
                <i class="fas fa-list-ul mr-2"></i> Report for <strong>{{ $exam->name }}</strong>
                (Class: {{ $class->name }} | Section: {{ $section->name }})
            </h6>
            <button onclick="window.print()" class="btn btn-sm btn-light font-weight-bold">
                <i class="fas fa-print mr-1"></i> Print
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th width="8%" class="text-center">Roll No</th>
                            <th width="15%">Student ID</th>
                            <th width="25%">Student Name</th>
                            <th width="42%">Registered Subjects/Papers</th>
                            <th width="10%" class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($studentExams as $se)
                            <tr>
                                <td class="text-center align-middle"><strong>{{ $se->student_roll }}</strong></td>
                                <td class="align-middle">{{ $se->student->student_id }}</td>
                                <td class="align-middle">
                                    <strong>{{ $se->student->full_name }}</strong><br>
                                    <small
                                        class="text-muted">{{ $se->student->father_mobile ?? $se->student->mother_mobile }}</small>
                                </td>
                                <td>
                                    <ul class="list-unstyled mb-0 m-0 p-0" style="font-size: 0.9em; column-count: 2;">
                                        @foreach ($se->papers as $paper)
                                            <li><i class="fas fa-check text-success mr-1"></i>
                                                {{ $paper->subject->subject_name }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="text-center align-middle">
                                    @if ($se->payment_status === 'paid')
                                        <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i>
                                            Paid</span>
                                    @else
                                        <span class="badge badge-warning px-2 py-1 text-dark"><i
                                                class="fas fa-hourglass-half mr-1"></i> Unpaid</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                                    <h5>No Data Found</h5>
                                    <p class="mb-0">No students in this class/section have completed the form fill up for
                                        this exam yet.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($studentExams->isNotEmpty())
            <div class="card-footer bg-white text-muted small text-right">
                Total Students Registered: <strong>{{ $studentExams->count() }}</strong>
            </div>
        @endif
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .card,
            .card * {
                visibility: visible;
            }

            .card {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none !important;
                box-shadow: none !important;
            }

            .btn,
            form {
                display: none !important;
            }
        }
    </style>
@endsection

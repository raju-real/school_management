@extends('frontend.layouts.master')

@section('title', 'Result for ' . $student->full_name)

@section('content')
    <div class="container mt-4 mb-5">
        <div class="row">
            <!-- Student Info -->
            <div class="col-md-4 mb-4">
                <div class="widget shadow-sm sticky-top" style="top: 80px;">
                    <div class="text-center mb-3">
                        @if ($student->photo)
                            <img src="{{ asset('storage/' . $student->photo) }}" class="rounded-circle border"
                                style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle border d-inline-flex justify-content-center align-items-center bg-light"
                                style="width: 120px; height: 120px;">
                                <i class="fas fa-user fa-3x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <h4 class="text-center text-primary font-weight-bold">{{ $student->full_name }}</h4>
                    <p class="text-center text-muted mb-4 pb-3 border-bottom">Student ID: {{ $student->student_id }}</p>

                    <table class="table table-sm table-borderless font-weight-bold">
                        <tr>
                            <td class="text-muted" width="40%">Father's Name</td>
                            <td>{{ $student->father_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Mother's Name</td>
                            <td>{{ $student->mother_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Gender</td>
                            <td>{{ ucfirst($student->gender) ?? '-' }}</td>
                        </tr>
                    </table>
                    <div class="mt-4 text-center">
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm"><i
                                class="fas fa-arrow-left mr-1"></i> Back to Top</a>
                    </div>
                </div>
            </div>

            <!-- Results List -->
            <div class="col-md-8">
                <h4 class="widget-title mb-4"><i class="fas fa-award mr-2 text-warning"></i> Published Results</h4>

                @forelse($results as $res)
                    @php
                        $stdExam = $res->studentExam;
                        $exam = $stdExam->exam;
                        $class = $stdExam->schoolClass;
                    @endphp
                    <div class="widget mb-4 border border-light shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                            <div>
                                <h5 class="text-primary font-weight-bold mb-1">{{ $exam->name }}</h5>
                                <span class="badge badge-primary px-2 py-1">Class: {{ $class->name }}</span>
                                <span class="badge badge-info px-2 py-1">Roll No: {{ $stdExam->student_roll }}</span>
                            </div>
                            <div class="text-right">
                                <div
                                    class="display-4 font-weight-bold {{ $res->grade_point == 'F' || $res->grade_point == 'F (AB)' ? 'text-danger' : 'text-success' }}">
                                    {{ $res->grade_point }}
                                </div>
                                <div class="text-muted font-weight-bold">GPA: {{ number_format($res->gpa, 2) }}</div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-left" width="40%">Subject Name</th>
                                        <th>Full Marks</th>
                                        <th>Obtained</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($stdExam->marks as $mark)
                                        @php
                                            $sub = $mark->subject;
                                            $pm = $sub->full_marks > 0 ? ($mark->marks / $sub->full_marks) * 100 : 0;
                                            $gp = 0;
                                            $lg = 'F';

                                            if (!$mark->is_absent) {
                                                if ($pm >= 80) {
                                                    $lg = 'A+';
                                                } elseif ($pm >= 70) {
                                                    $lg = 'A';
                                                } elseif ($pm >= 60) {
                                                    $lg = 'A-';
                                                } elseif ($pm >= 50) {
                                                    $lg = 'B';
                                                } elseif ($pm >= 40) {
                                                    $lg = 'C';
                                                } elseif ($pm >= 33) {
                                                    $lg = 'D';
                                                }
                                            }
                                        @endphp
                                        <tr>
                                            <td class="text-left font-weight-bold text-muted">{{ $sub->subject_name }}</td>
                                            <td class="text-muted">{{ floatval($sub->full_marks) }}</td>
                                            <td
                                                class="font-weight-bold {{ $mark->is_absent ? 'text-danger' : 'text-primary' }}">
                                                {{ $mark->is_absent ? 'ABSENT' : floatval($mark->marks) }}
                                            </td>
                                            <td>
                                                @if ($mark->is_absent)
                                                    <span class="badge badge-danger">F (AB)</span>
                                                @else
                                                    <span
                                                        class="badge {{ $lg == 'F' ? 'badge-danger' : 'badge-success' }}">{{ $lg }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light font-weight-bold">
                                    <tr>
                                        <td colspan="2" class="text-right text-muted">Total Marks:</td>
                                        <td class="text-primary">{{ floatval($res->total_marks) }}</td>
                                        <td>
                                            <div
                                                class="badge {{ $res->remarks == 'Passed' ? 'badge-success' : 'badge-danger' }}">
                                                {{ strtoupper($res->remarks) }}
                                            </div>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-warning p-4 text-center">
                        <i class="fas fa-folder-open fa-3x mb-3 text-warning opacity-50"></i>
                        <h5 class="font-weight-bold">No results published yet!</h5>
                        <p class="mb-0 text-muted">Results for this student will appear here once they are officially
                            published by the school administration.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

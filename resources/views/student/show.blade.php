@extends('layouts.app')
@section('title', 'Student Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Student Management</h3>
        <a href="{{ route('students.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Back to
            List</a>
    </div>
    <div class="card admin-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-user mr-2"></i>Student Details:
                {{ $student->full_name }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th style="width: 200px;">Student ID (Device)</th>
                                    <td>{{ $student->student_no }}</td>
                                </tr>
                                <tr>
                                    <th>Student ID (School)</th>
                                    <td>{{ $student->student_id }}</td>
                                </tr>
                                <tr>
                                    <th>Full Name</th>
                                    <td>{{ $student->full_name }}</td>
                                </tr>
                                <tr>
                                    <th>Nick Name</th>
                                    <td>{{ $student->nick_name }}</td>
                                </tr>
                                <tr>
                                    <th>Class</th>
                                    <td>{{ optional($student->schoolClass)->name }}</td>
                                </tr>
                                <tr>
                                    <th>Section</th>
                                    <td>{{ optional($student->section)->name }}</td>
                                </tr>
                                <tr>
                                    <th>Roll Number</th>
                                    <td>{{ $student->roll }}</td>
                                </tr>
                                <tr>
                                    <th>Father's Name</th>
                                    <td>{{ $student->father_name }}</td>
                                </tr>
                                <tr>
                                    <th>Mother's Name</th>
                                    <td>{{ $student->mother_name }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th style="width: 200px;">Father Mobile</th>
                                    <td>{{ $student->father_mobile }}</td>
                                </tr>
                                <tr>
                                    <th>Mother Mobile</th>
                                    <td>{{ $student->mother_mobile }}</td>
                                </tr>
                                <tr>
                                    <th>Nationality</th>
                                    <td>{{ $student->nationality }}</td>
                                </tr>
                                <tr>
                                    <th>Religion</th>
                                    <td>{{ $student->religion }}</td>
                                </tr>
                                <tr>
                                    <th>Gender</th>
                                    <td>{{ $student->gender }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>{{ $student->status ?? 'Active' }}</td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $student->created_at->format('d M, Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At</th>
                                    <td>{{ $student->updated_at->format('d M, Y h:i A') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

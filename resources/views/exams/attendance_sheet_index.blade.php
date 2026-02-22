@extends('layouts.app')
@section('title', 'Generate Attendance Sheets')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card admin-card">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h5 class="card-title text-primary"><i class="fas fa-clipboard-list mr-2"></i> Print Attendance Sheets
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Select an Exam, Class, and Section to generate printable PDF Attendance Sheets for
                        registered students.</p>

                    <form action="{{ route('exams.attendance-sheet.generate') }}" method="POST" target="_blank"
                        class="mt-4">
                        @csrf
                        <div class="row bg-light p-4 rounded shadow-sm border">
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Select Class</label>
                                    <select name="class_id" id="class_id" class="form-control select2" required>
                                        <option value="">Select Class</option>
                                        @foreach (\App\Models\SchoolClass::orderBy('numeric_value')->get() as $class)
                                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Select Section</label>
                                    <select name="section_id" id="section_id" class="form-control select2" required>
                                        <option value="">Select Section</option>
                                        @foreach (\App\Models\Section::orderBy('name')->get() as $section)
                                            <option value="{{ $section->id }}">{{ $section->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Select Exam</label>
                                    <select name="exam_id" class="form-control select2" required>
                                        <option value="">Select Exam</option>
                                        @foreach (\App\Models\Exam::where('is_active', true)->orderBy('created_at', 'desc')->get() as $exam)
                                            <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary-admin w-100 font-weight-bold">
                                    <i class="fas fa-print mr-2"></i> Generate
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

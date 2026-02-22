@extends('layouts.app')
@section('title', 'Form Fill Up Report')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card admin-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title text-primary"><i class="fas fa-file-alt mr-2"></i> Class-wise Form Fill Up Report
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('exams.form-fillup-report.fetch') }}" method="POST">
                        @csrf
                        <div class="row bg-light p-3 rounded shadow-sm mb-0">
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Select Class</label>
                                    <select name="class_id" id="class_id" class="form-control select2" required>
                                        <option value="">Select Class</option>
                                        @foreach (\App\Models\SchoolClass::orderBy('numeric_value')->get() as $class)
                                            <option value="{{ $class->id }}"
                                                {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                                {{ $class->name }}</option>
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
                                            <option value="{{ $section->id }}"
                                                {{ request('section_id') == $section->id ? 'selected' : '' }}>
                                                {{ $section->name }}</option>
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
                                            <option value="{{ $exam->id }}"
                                                {{ request('exam_id') == $exam->id ? 'selected' : '' }}>{{ $exam->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <div class="form-group mb-0 w-100">
                                    <button type="submit" class="btn btn-primary-admin w-100">
                                        <i class="fas fa-search px-1"></i> Generate
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @yield('report_content')

        </div>
    </div>
@endsection

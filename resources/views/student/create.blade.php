@extends('layouts.app')
@section('title', 'Add Student')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Add Student</h3>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <div class="card admin-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-plus-circle mr-2"></i> Student Information</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('students.store') }}" method="POST" id="prevent-form">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Student ID {!! starSign() !!}</label>
                            <input type="text" name="student_id" value="{{ old('student_id') }}"
                                class="form-control {{ hasError('student_id') }}" placeholder="Student ID">
                            @error('student_id')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Full Name {!! starSign() !!}</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}"
                                class="form-control {{ hasError('full_name') }}" placeholder="Full Name">
                            @error('full_name')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nick Name</label>
                            <input type="text" name="nick_name" value="{{ old('nick_name') }}"
                                class="form-control {{ hasError('nick_name') }}" placeholder="Nick Name">
                            @error('nick_name')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Class</label>
                            <select name="class_id" id="class_id" class="form-control select2 {{ hasError('class_id') }}">
                                <option value="">Select Class</option>
                                @foreach (getClassList() as $classId => $className)
                                    <option value="{{ $classId }}"
                                        {{ old('class_id') == $classId ? 'selected' : '' }}>{{ $className }}</option>
                                @endforeach
                            </select>
                            @error('class_id')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Section</label>
                            <select name="section_id" id="section_id"
                                class="form-control select2 {{ hasError('section_id') }}">
                                <option value="">Select Section</option>
                                {{-- Loaded dynamically based on class selection --}}
                            </select>
                            @error('section_id')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Roll</label>
                            <input type="text" name="roll" value="{{ old('roll') }}"
                                class="form-control {{ hasError('roll') }}" placeholder="Roll">
                            @error('roll')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Father's Name</label>
                            <input type="text" name="father_name" value="{{ old('father_name') }}"
                                class="form-control {{ hasError('father_name') }}" placeholder="Father Name">
                            @error('father_name')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Mother's Name</label>
                            <input type="text" name="mother_name" value="{{ old('mother_name') }}"
                                class="form-control {{ hasError('mother_name') }}" placeholder="Mother Name">
                            @error('mother_name')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Father Mobile</label>
                            <input type="text" name="father_mobile" value="{{ old('father_mobile') }}"
                                class="form-control {{ hasError('father_mobile') }}" placeholder="Father Mobile">
                            @error('father_mobile')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Mother Mobile</label>
                            <input type="text" name="mother_mobile" value="{{ old('mother_mobile') }}"
                                class="form-control {{ hasError('mother_mobile') }}" placeholder="Mother Mobile">
                            @error('mother_mobile')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nationality</label>
                            <input type="text" name="nationality" value="{{ old('nationality') }}"
                                class="form-control {{ hasError('nationality') }}" placeholder="Nationality">
                            @error('nationality')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Religion</label>
                            <input type="text" name="religion" value="{{ old('religion') }}"
                                class="form-control {{ hasError('religion') }}" placeholder="Religion">
                            @error('religion')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-control select2 {{ hasError('gender') }}">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                                {!! displayError($message) !!}
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="text-right mt-2">
                    <x-submit-button />
                </div>
            </form>
        </div>
    </div>
@endsection

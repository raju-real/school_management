@extends('layouts.app')
@section('title', 'Edit Subject')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Edit Subject</h3>
        <a href="{{ route('subjects.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <div class="card admin-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-edit mr-2"></i> Subject Information</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('subjects.update', $subject->id) }}" id="prevent-form" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label class="form-label" for="class_id">Select Class {!! starSign() !!}</label>
                        <select name="class_id" id="class_id" class="form-control select2 {{ hasError('class_id') }}">
                            <option value="">-- Select Class --</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ old('class_id', $subject->class_id) == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_id')
                            {!! displayError($message) !!}
                        @enderror
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="form-label" for="type">Type {!! starSign() !!}</label>
                        <select name="type" id="type" class="form-control select2 {{ hasError('type') }}">
                            <option value="compulsory" {{ old('type', $subject->type) == 'compulsory' ? 'selected' : '' }}>
                                Compulsory</option>
                            <option value="optional" {{ old('type', $subject->type) == 'optional' ? 'selected' : '' }}>
                                Optional</option>
                        </select>
                        @error('type')
                            {!! displayError($message) !!}
                        @enderror
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="form-label" for="subject_code">Subject Code</label>
                        <input type="text" name="subject_code" id="subject_code"
                            class="form-control {{ hasError('subject_code') }}"
                            value="{{ old('subject_code', $subject->subject_code) }}">
                        @error('subject_code')
                            {!! displayError($message) !!}
                        @enderror
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="form-label" for="subject_name">Subject Name {!! starSign() !!}</label>
                        <input type="text" name="subject_name" id="subject_name"
                            class="form-control {{ hasError('subject_name') }}"
                            value="{{ old('subject_name', $subject->subject_name) }}">
                        @error('subject_name')
                            {!! displayError($message) !!}
                        @enderror
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="form-label" for="full_marks">Full Marks {!! starSign() !!}</label>
                        <input type="number" name="full_marks" id="full_marks"
                            class="form-control {{ hasError('full_marks') }}"
                            value="{{ old('full_marks', $subject->full_marks) }}">
                        @error('full_marks')
                            {!! displayError($message) !!}
                        @enderror
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="form-label" for="theory_marks">Theory Marks {!! starSign() !!}</label>
                        <input type="number" name="theory_marks" id="theory_marks"
                            class="form-control {{ hasError('theory_marks') }}"
                            value="{{ old('theory_marks', $subject->theory_marks) }}">
                        @error('theory_marks')
                            {!! displayError($message) !!}
                        @enderror
                    </div>
                    <div class="col-md-4 form-group">
                        <label class="form-label" for="incourse_marks">Incourse Marks {!! starSign() !!}</label>
                        <input type="number" name="incourse_marks" id="incourse_marks"
                            class="form-control {{ hasError('incourse_marks') }}"
                            value="{{ old('incourse_marks', $subject->incourse_marks) }}">
                        @error('incourse_marks')
                            {!! displayError($message) !!}
                        @enderror
                    </div>
                </div>

                <div class="text-right mt-2">
                    <x-submit-button />
                </div>
            </form>
        </div>
    </div>
@endsection

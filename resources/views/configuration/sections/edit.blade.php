@extends('layouts.app')
@section('title', 'Edit Section')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Edit Section</h3>
        <a href="{{ route('sections.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <div class="card admin-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-edit mr-2"></i> Section Information</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('sections.update', $section->id) }}" id="prevent-form" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label class="form-label" for="class_id">Select Class {!! starSign() !!}</label>
                        <select name="class_id" id="class_id" class="form-control select2 {{ hasError('class_id') }}">
                            <option value="">-- Select Class --</option>
                            @foreach ($classes as $class)
                                <option value="{{ $class->id }}"
                                    {{ old('class_id', $section->class_id) == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('class_id')
                            {!! displayError($message) !!}
                        @enderror
                    </div>

                    <div class="col-md-4 form-group">
                        <label class="form-label" for="name">Section Name {!! starSign() !!}</label>
                        <input type="text" name="name" id="name" class="form-control {{ hasError('name') }}"
                            value="{{ old('name', $section->name) }}">
                        @error('name')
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

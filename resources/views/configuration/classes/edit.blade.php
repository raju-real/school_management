@extends('layouts.app')
@section('title', 'Edit Class')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Edit Class</h3>
        <a href="{{ route('classes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <div class="card admin-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-edit mr-2"></i> Class Information</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('classes.update', $class->id) }}" id="prevent-form" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label class="form-label" for="name">Class Name {!! starSign() !!}</label>
                        <input type="text" name="name" id="name" class="form-control {{ hasError('name') }}"
                            value="{{ old('name', $class->name) }}">
                        @error('name')
                            {!! displayError($message) !!}
                        @enderror
                    </div>

                    <div class="col-md-4 form-group">
                        <label class="form-label" for="numeric_value">Numeric Value</label>
                        <input type="number" name="numeric_value" id="numeric_value"
                            class="form-control {{ hasError('numeric_value') }}"
                            value="{{ old('numeric_value', $class->numeric_value) }}">
                        @error('numeric_value')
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

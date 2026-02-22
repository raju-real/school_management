@extends('layouts.app')
@section('title', 'Add Class')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Add Class</h3>
        <a href="{{ route('classes.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <div class="card admin-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-plus-circle mr-2"></i> Class Information</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('classes.store') }}" id="prevent-form" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label class="form-label" for="name">Class Name {!! starSign() !!}</label>
                        <input type="text" name="name" id="name" class="form-control {{ hasError('name') }}"
                            value="{{ old('name') }}" placeholder="e.g. Six, Seven, Eight">
                        @error('name')
                            {!! displayError($message) !!}
                        @enderror
                    </div>

                    <div class="col-md-4 form-group">
                        <label class="form-label" for="numeric_value">Numeric Value</label>
                        <input type="number" name="numeric_value" id="numeric_value"
                            class="form-control {{ hasError('numeric_value') }}" value="{{ old('numeric_value') }}"
                            placeholder="e.g. 6, 7, 8">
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

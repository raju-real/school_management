@extends('layouts.app')
@section('title', 'Import Students')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Import Students</h3>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back
        </a>
    </div>

    <div class="card admin-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title"><i class="fas fa-file-excel mr-2"></i> Upload Students File</h5>
            <a href="{{ route('students.demo-csv') }}" class="btn btn-success btn-sm">
                <i class="fas fa-download mr-1"></i> Download Demo CSV
            </a>
        </div>
        <div class="card-body">
            <div class="alert alert-info">
                <strong>Important:</strong> Your Excel or CSV file must have exactly these header columns:
                <br><code>student_id</code>, <code>full_name</code>, <code>nick_name</code>, <code>class</code>,
                <code>section</code>, <code>roll</code>, <code>father_name</code>, <code>mother_name</code>,
                <code>father_mobile</code>,
                <code>mother_mobile</code>, <code>nationality</code>, <code>religion</code>, <code>gender</code>.
                <br><code>student_id</code> and <code>full_name</code> are required.
                <br><strong>Note:</strong> For <code>class</code> use the class <strong>numeric value</strong> (e.g. 6, 7,
                10) and for <code>section</code> use the section <strong>name</strong> (e.g. A, B).
            </div>

            <form action="{{ route('students.upload') }}" method="POST" enctype="multipart/form-data" id="prevent-form">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Select File (XLS, XLSX, CSV) {!! starSign() !!}</label>
                            <input type="file" name="file"
                                class="form-control-file @error('file') is-invalid @enderror"
                                accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                            @error('file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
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

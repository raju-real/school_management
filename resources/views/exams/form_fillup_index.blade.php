@extends('layouts.app')
@section('title', 'Form Fill Up')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title"><i class="fas fa-edit mr-2"></i> Exam Form Fill Up</h5>
                </div>
                <div class="card-body">
                    @php
                        $refetch = session('refetch');
                        $preClass = $refetch['class_id'] ?? null;
                        $preSection = $refetch['section_id'] ?? null;
                        $preExam = $refetch['exam_id'] ?? null;
                    @endphp

                    <form action="{{ route('exams.form-fillup.fetch') }}" method="POST" id="fetchForm">
                        @csrf
                        <div class="row bg-light p-3 rounded shadow-sm mb-4">
                            <div class="col-md-2">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Select Class</label>
                                    <select name="class_id" id="class_id" class="form-control select2" required>
                                        <option value="">Select Class</option>
                                        @foreach (\App\Models\SchoolClass::orderBy('numeric_value')->get() as $class)
                                            <option value="{{ $class->id }}"
                                                {{ $preClass == $class->id ? 'selected' : '' }}>
                                                {{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Select Section</label>
                                    <select name="section_id" id="section_id" class="form-control select2" required>
                                        <option value="">Select Section</option>
                                        {{-- Pre-load sections for the pre-selected class after redirect --}}
                                        @if ($preClass)
                                            @foreach (\App\Models\Section::where('class_id', $preClass)->orderBy('name')->get() as $section)
                                                <option value="{{ $section->id }}"
                                                    {{ $preSection == $section->id ? 'selected' : '' }}>{{ $section->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Roll (Optional)</label>
                                    <input type="text" name="roll" class="form-control" value="{{ request('roll') }}"
                                        placeholder="Roll No">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Select Exam</label>
                                    <select name="exam_id" id="exam_id" class="form-control select2" required>
                                        <option value="">Select Exam</option>
                                        @foreach (\App\Models\Exam::where('is_active', true)->orderBy('created_at', 'desc')->get() as $exam)
                                            <option value="{{ $exam->id }}"
                                                {{ $preExam == $exam->id ? 'selected' : '' }}>{{ $exam->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <div class="form-group mb-0 w-100">
                                    <button type="submit" class="btn btn-primary-admin w-100">
                                        <i class="fas fa-search px-1"></i> Fetch
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    @yield('table_content')
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        @if (session('refetch'))
            // Auto-submit fetch form after successful save so the table reloads
            $(document).ready(function() {
                $('#fetchForm').submit();
            });
        @endif
    </script>
@endpush

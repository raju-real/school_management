@extends('layouts.app')
@section('title', 'Mark Entry')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title text-primary"><i class="fas fa-edit mr-2"></i> Exam Mark Entry</h5>
                </div>
                <div class="card-body">
                    @php
                        $refetch = session('refetch');
                        $preClass = $refetch['class_id'] ?? null;
                        $preSection = $refetch['section_id'] ?? null;
                        $preExam = $refetch['exam_id'] ?? null;
                        $preSubject = $refetch['subject_id'] ?? null;
                    @endphp

                    <form action="{{ route('marks.entry.fetch') }}" method="POST" id="fetchForm">
                        @csrf
                        <div class="row bg-light p-3 rounded shadow-sm mb-4">
                            <div class="col-md-3 form-group mb-2">
                                <label class="font-weight-bold small mb-1">Select Exam</label>
                                <select name="exam_id" id="exam_id" class="form-control form-control-sm select2" required>
                                    <option value="">Select Exam</option>
                                    @foreach (\App\Models\Exam::where('is_active', true)->orderBy('created_at', 'desc')->get() as $exam)
                                        <option value="{{ $exam->id }}" {{ $preExam == $exam->id ? 'selected' : '' }}>
                                            {{ $exam->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="font-weight-bold small mb-1">Select Class</label>
                                <select name="class_id" id="class_id" class="form-control form-control-sm select2"
                                    required>
                                    <option value="">Select Class</option>
                                    @foreach (\App\Models\SchoolClass::orderBy('numeric_value')->get() as $class)
                                        <option value="{{ $class->id }}" {{ $preClass == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 form-group mb-2">
                                <label class="font-weight-bold small mb-1">Select Section</label>
                                <select name="section_id" id="section_id" class="form-control form-control-sm select2"
                                    required>
                                    <option value="">Select Section</option>
                                    @if ($preClass)
                                        @foreach (\App\Models\Section::where('class_id', $preClass)->orderBy('name')->get() as $section)
                                            <option value="{{ $section->id }}"
                                                {{ $preSection == $section->id ? 'selected' : '' }}>
                                                {{ $section->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-3 form-group mb-2">
                                <label class="font-weight-bold small mb-1">Select Subject</label>
                                <select name="subject_id" id="subject_id" class="form-control form-control-sm select2"
                                    required>
                                    <option value="">Select Subject</option>
                                    @if ($preClass)
                                        @foreach (\App\Models\Subject::where('class_id', $preClass)->orderBy('subject_name')->get() as $subject)
                                            <option value="{{ $subject->id }}"
                                                {{ $preSubject == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->subject_name }} ({{ $subject->subject_code }})
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end mb-2">
                                <button type="submit" class="btn btn-primary-admin w-100 btn-sm font-weight-bold">
                                    <i class="fas fa-search px-1"></i> Fetch
                                </button>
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
        $(document).ready(function() {
            var APP_URL = '{{ url('/') }}';

            // Dynamic Subject loader on Class change
            $(document).on('change', '#class_id', function() {
                var classId = $(this).val();
                var $subjectSelect = $('#subject_id');
                $subjectSelect.empty().append('<option value="">Select Subject</option>');

                if (classId) {
                    $.ajax({
                        url: APP_URL + '/get-subjects/' + classId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            $.each(data, function(key, sub) {
                                $subjectSelect.append('<option value="' + sub.id +
                                    '">' + sub.subject_name + ' (' + sub
                                    .subject_code + ')</option>');
                            });
                            $subjectSelect.trigger('change.select2');
                        }
                    });
                }
            });

            @if (session('refetch'))
                $('#fetchForm').submit();
            @endif
        });
    </script>
@endpush

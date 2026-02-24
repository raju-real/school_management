@extends('layouts.app')
@section('title', 'Generate Result')

@section('content')
    <div class="row">
        <div class="col-8 offset-2">
            <div class="card admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title text-primary"><i class="fas fa-magic mr-2"></i> Generate Student Results</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Select the exam, class, and section to calculate GPA, Grade, and Total Marks
                        based on the BD Grading System. If any student has missing marks, they will be skipped.</p>

                    <form action="{{ route('results.generate.process') }}" method="POST">
                        @csrf
                        <div class="row bg-light p-3 rounded shadow-sm mb-4">
                            <div class="col-md-4 form-group mb-2">
                                <label class="font-weight-bold small mb-1">Select Exam</label>
                                <select name="exam_id" id="exam_id" class="form-control form-control-sm select2" required>
                                    <option value="">Select Exam</option>
                                    @foreach (\App\Models\Exam::where('is_active', true)->orderBy('created_at', 'desc')->get() as $exam)
                                        <option value="{{ $exam->id }}">
                                            {{ $exam->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="font-weight-bold small mb-1">Select Class</label>
                                <select name="class_id" id="class_id" class="form-control form-control-sm select2"
                                    required>
                                    <option value="">Select Class</option>
                                    @foreach (\App\Models\SchoolClass::orderBy('numeric_value')->get() as $class)
                                        <option value="{{ $class->id }}">
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <label class="font-weight-bold small mb-1">Select Section</label>
                                <select name="section_id" id="section_id" class="form-control form-control-sm select2"
                                    required>
                                    <option value="">Select Section</option>
                                </select>
                            </div>
                        </div>
                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-primary font-weight-bold px-5">
                                <i class="fas fa-cogs mr-2"></i> Generate Publish Ready Result
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        var APP_URL = '{{ url('/') }}';
        $('#class_id').on('change', function() {
            var classId = $(this).val();
            var $section = $('#section_id');
            $section.empty().append('<option value="">Select Section</option>');
            if (classId) {
                $.get(APP_URL + '/get-sections/' + classId, function(data) {
                    $.each(data, function(index, sec) {
                        $section.append('<option value="' + sec.id + '">' + sec.name + '</option>');
                    });
                });
            }
        });
    </script>
@endpush

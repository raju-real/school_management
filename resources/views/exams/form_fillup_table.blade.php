@extends('exams.form_fillup_index')

@section('table_content')
    <div class="card shadow-none border mt-4">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0"><i class="fas fa-users mr-2"></i> Eligible Students for <strong>{{ $exam->name }}</strong>
                (Class: {{ $class->name }} | Section: {{ $section->name }})</h6>
        </div>

        <form action="{{ route('exams.form-fillup.store') }}" method="POST">
            @csrf
            <input type="hidden" name="exam_id" value="{{ $exam->id }}">
            <input type="hidden" name="class_id" value="{{ $class->id }}">
            <input type="hidden" name="section_id" value="{{ $section->id }}">

            <div class="card-body p-0">
                <div class="bg-light p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Select Students</h6>
                    <div class="input-group" style="width: 300px;">
                        <input type="text" id="studentSearch" class="form-control" name="studentSearch"
                            placeholder="Search by ID, Roll or Name...">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th width="5%" class="text-center">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th width="15%">Student ID</th>
                                <th width="5%">Roll</th>
                                <th width="25%">Name</th>
                                <th width="40%">Select Subjects (Papers)</th>
                                <th width="10%" class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                @php
                                    // Identify if student already filled up form
                                    $existingLog = $studentExams->get($student->id);
                                    $existingSubjectIds = $existingLog
                                        ? $existingLog->papers->pluck('subject_id')->toArray()
                                        : [];
                                    $isFilled = $existingLog ? true : false;
                                @endphp
                                <tr class="student-row">
                                    <td class="text-center">
                                        <input type="checkbox" name="student_ids[]" value="{{ $student->id }}"
                                            class="studentCheckbox" {{ $isFilled ? 'checked' : '' }}>
                                    </td>
                                    <td>{{ $student->student_id }}</td>
                                    <td>{{ $student->roll }}</td>
                                    <td><strong>{{ $student->full_name }}</strong></td>
                                    <td>
                                        <div class="row">
                                            @forelse($subjects as $subject)
                                                <div class="col-md-6 mb-1">
                                                    <div class="custom-control custom-checkbox custom-control-inline">
                                                        <input type="checkbox"
                                                            id="sub_{{ $student->id }}_{{ $subject->id }}"
                                                            name="subjects[{{ $student->id }}][]"
                                                            value="{{ $subject->id }}"
                                                            class="custom-control-input subjectCheckbox_{{ $student->id }}"
                                                            {{ empty($existingSubjectIds) || in_array($subject->id, $existingSubjectIds) ? 'checked' : '' }}>
                                                        <label class="custom-control-label font-weight-normal text-sm"
                                                            for="sub_{{ $student->id }}_{{ $subject->id }}">{{ $subject->subject_name }}</label>
                                                    </div>
                                                </div>
                                            @empty
                                                <span class="text-muted small">No subjects found for this class. Please
                                                    configure subjects first.</span>
                                            @endforelse
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        @if ($isFilled)
                                            <span class="badge badge-success px-2 py-1"><i
                                                    class="fas fa-check-circle mr-1"></i> Filled</span>
                                        @else
                                            <span class="badge badge-secondary px-2 py-1">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-exclamation-triangle mr-2"></i> No active students found in this
                                        section.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($students->isNotEmpty())
                <div class="card-footer bg-white text-right">
                    <button type="submit" class="btn btn-success px-4 py-2 font-weight-bold">
                        <i class="fas fa-save mr-2"></i> Save Form Fill Up
                    </button>
                </div>
            @endif
        </form>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // Master Checkbox
            $('#selectAll').on('change', function() {
                var isChecked = $(this).prop('checked');
                $('.studentCheckbox').prop('checked', isChecked);

                // Optionally toggle all subjects too
                $('.studentCheckbox').each(function() {
                    var studentId = $(this).val();
                    $('.subjectCheckbox_' + studentId).prop('checked', isChecked);
                });
            });

            // If uncheck student, uncheck their subjects
            $('.studentCheckbox').on('change', function() {
                var studentId = $(this).val();
                var isChecked = $(this).prop('checked');
                $('.subjectCheckbox_' + studentId).prop('checked', isChecked);
            });

            // If sub checked, ensure student is checked
            $('[class^=subjectCheckbox_]').on('change', function() {
                var studentId = $(this).attr('class').match(/subjectCheckbox_(\d+)/)[1];
                if ($(this).prop('checked')) {
                    $('input[name="student_ids[]"][value="' + studentId + '"]').prop('checked', true);
                }
            });

            // Search filter functionality
            $('#studentSearch').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('.student-row').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
@endpush

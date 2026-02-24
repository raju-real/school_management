@extends('exams.marks_entry_index')

@section('table_content')
    <div class="card shadow-none border mt-4">
        <div class="card-header bg-primary text-white py-2">
            <h6 class="mb-0 small font-weight-bold">
                <i class="fas fa-list-ol mr-2"></i> Input Marks: {{ $exam->name }} | {{ $class->name }} |
                {{ $section->name }} | {{ $subject->subject_name }} ({{ $subject->subject_code }})
            </h6>
        </div>

        <form action="{{ route('marks.entry.store') }}" method="POST">
            @csrf
            <input type="hidden" name="exam_id" value="{{ $exam->id }}">
            <input type="hidden" name="class_id" value="{{ $class->id }}">
            <input type="hidden" name="section_id" value="{{ $section->id }}">
            <input type="hidden" name="subject_id" value="{{ $subject->id }}">

            <div class="card-body p-0">
                <div class="bg-light p-3 border-bottom d-flex align-items-center">
                    <div class="mr-auto">
                        <label class="font-weight-bold small mb-1">Examinee By (Teacher) <span
                                class="text-danger">*</span></label>
                        <select name="examinee_by" class="form-control form-control-sm select2" style="width: 250px"
                            required>
                            <option value="">Select Teacher</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <input type="text" id="studentSearch" class="form-control" placeholder="Search ID, Roll...">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                    </div>
                </div>

                <div class="table-responsive" style="max-height: 500px">
                    <table class="table table-bordered table-striped table-sm mb-0">
                        <thead class="bg-light sticky-top">
                            <tr>
                                <th width="10%">Student ID</th>
                                <th width="10%">Roll No</th>
                                <th width="30%">Name</th>
                                <th width="20%">Full Marks: {{ $subject->full_marks }}</th>
                                <th width="15%" class="text-center">Marks Obtained</th>
                                <th width="15%" class="text-center">Is Absent?</th>
                            </tr>
                        </thead>
                        <tbody id="studentTableBody">
                            @forelse ($studentExams as $index => $stExam)
                                @php
                                    $student = $stExam->student;
                                    $markRecord = $stExam->marks->first();
                                    $obtainedMarks = $markRecord ? floatval($markRecord->marks) : '';
                                    $isAbsent = $markRecord && $markRecord->is_absent ? true : false;
                                @endphp
                                <tr>
                                    <td class="align-middle">
                                        <input type="hidden" name="marks[{{ $index }}][student_exam_id]"
                                            value="{{ $stExam->id }}">
                                        {{ $student->student_id }}
                                    </td>
                                    <td class="align-middle text-center">{{ $stExam->student_roll }}</td>
                                    <td class="align-middle font-weight-bold">{{ $student->full_name }}</td>
                                    <td class="align-middle text-muted small">
                                        Th: {{ $subject->theory_marks ?? 0 }} | Inc: {{ $subject->incourse_marks ?? 0 }}
                                    </td>
                                    <td class="align-middle px-3">
                                        <input type="number" name="marks[{{ $index }}][mark]"
                                            class="form-control form-control-sm mark-input {{ $isAbsent ? 'd-none' : '' }}"
                                            step="0.01" min="0" max="{{ $subject->full_marks }}"
                                            value="{{ $obtainedMarks }}" {{ $isAbsent ? 'disabled' : '' }}
                                            placeholder="Enter Marks">
                                        <span
                                            class="badge badge-danger absent-badge {{ $isAbsent ? '' : 'd-none' }} w-100 py-2">ABSENT
                                            (0.00)</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input absent-toggle"
                                                id="absent_{{ $index }}"
                                                name="marks[{{ $index }}][is_absent]" value="1"
                                                {{ $isAbsent ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="absent_{{ $index }}"></label>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="fas fa-clipboard-list fa-2x mb-2 opacity-50 d-block"></i>
                                        No students found who registered for this subject.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white text-right py-3">
                    <button type="submit" class="btn btn-success font-weight-bold px-4">
                        <i class="fas fa-save mr-2"></i> Save Marks
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // JavaScript to handle Absent Toggle
            $('.absent-toggle').on('change', function() {
                var isChecked = $(this).is(':checked');
                var $tr = $(this).closest('tr');
                var $input = $tr.find('.mark-input');
                var $badge = $tr.find('.absent-badge');

                if (isChecked) {
                    $input.addClass('d-none').prop('disabled', true);
                    $badge.removeClass('d-none');
                } else {
                    $input.removeClass('d-none').prop('disabled', false);
                    $badge.addClass('d-none');
                }
            });

            // Client-side search
            $("#studentSearch").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#studentTableBody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
@endpush

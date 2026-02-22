@extends('layouts.app')
@section('title', 'Exams')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card admin-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title"><i class="fas fa-list-alt"></i> Manage Exams</h5>
                    <button class="btn btn-primary-admin btn-sm text-white" data-toggle="modal" data-target="#examModal"
                        onclick="openCreateModal()">
                        <i class="fas fa-plus"></i> Add New Exam
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Exam Name</th>
                                    <th>Date Range</th>
                                    <th>Fee Type</th>
                                    <th>Fee Amount</th>
                                    <th>Status</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($exams as $exam)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $exam->name }}</strong></td>
                                        <td>
                                            @if ($exam->start_date || $exam->end_date)
                                                <small class="text-muted">
                                                    {{ $exam->start_date ? \Carbon\Carbon::parse($exam->start_date)->format('d M, Y') : 'TBA' }}
                                                    -
                                                    {{ $exam->end_date ? \Carbon\Carbon::parse($exam->end_date)->format('d M, Y') : 'TBA' }}
                                                </small>
                                            @else
                                                <span class="badge badge-light">Not Assigned</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge badge-info">{{ $exam->fee_type == 'per_paper' ? 'Per Paper' : 'Per Student' }}</span>
                                        </td>
                                        <td><strong>{{ number_format($exam->fee_amount, 2) }}</strong></td>
                                        <td>
                                            @if ($exam->is_active)
                                                <span class="badge badge-status badge-active">Active</span>
                                            @else
                                                <span class="badge badge-status badge-inactive">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <button class="btn btn-sm btn-info text-white"
                                                onclick="openEditModal({{ $exam->id }})">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <form action="{{ route('exams.destroy', $exam->id) }}" method="POST"
                                                class="d-inline-block"
                                                onsubmit="return confirm('WARNING: Are you sure you want to delete this Exam?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger text-white">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">No exams have been assigned
                                            yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Exam Modal -->
    <div class="modal fade" id="examModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 0.5rem">
                <div class="modal-header bg-primary text-white" style="border-radius: 0.5rem 0.5rem 0 0">
                    <h5 class="modal-title" id="examModalTitle"><i class="fas fa-pen-nib mr-2"></i> Create Exam</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="examForm" method="POST" action="{{ route('exams.store') }}">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="modal-body p-4 bg-light">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="font-weight-bold">Exam Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="examName" class="form-control shadow-sm" required
                                    placeholder="e.g. Final Term Examination 2026">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Start Date</label>
                                <input type="date" name="start_date" id="examStartDate" class="form-control shadow-sm">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">End Date</label>
                                <input type="date" name="end_date" id="examEndDate" class="form-control shadow-sm">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Fee Type <span class="text-danger">*</span></label>
                                <select name="fee_type" id="examFeeType" class="form-control shadow-sm" required>
                                    <option value="per_student">Per Student Registration</option>
                                    <option value="per_paper">Per Paper / Subject</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Fee Amount <span class="text-danger">*</span></label>
                                <div class="input-group shadow-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="number" step="0.01" name="fee_amount" id="examFeeAmount"
                                        class="form-control" required placeholder="0.00">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-white border-top-0">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4"><i class="fas fa-save mr-1"></i> Save
                            Exam</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        function openCreateModal() {
            $('#examModalTitle').html('<i class="fas fa-plus-circle mr-2"></i> Create New Exam');
            $('#examForm').attr('action', "{{ route('exams.store') }}");
            $('#formMethod').val('POST');
            $('#examName').val('');
            $('#examStartDate').val('');
            $('#examEndDate').val('');
            $('#examFeeType').val('per_student');
            $('#examFeeAmount').val('');
        }

        function openEditModal(id) {
            let url = "{{ route('exams.edit', ':id') }}".replace(':id', id);
            let updateUrl = "{{ route('exams.update', ':id') }}".replace(':id', id);

            $.get(url, function(data) {
                $('#examModalTitle').html('<i class="fas fa-edit mr-2"></i> Edit Exam');
                $('#examForm').attr('action', updateUrl);
                $('#formMethod').val('PUT');

                $('#examName').val(data.name);
                $('#examStartDate').val(data.start_date);
                $('#examEndDate').val(data.end_date);
                $('#examFeeType').val(data.fee_type);
                $('#examFeeAmount').val(data.fee_amount);

                $('#examModal').modal('show');
            });
        }

        // Submit via ajax for update
        $('#examForm').submit(function(e) {
            if ($('#formMethod').val() === 'PUT') {
                e.preventDefault();
                let form = $(this);
                $.ajax({
                    type: 'PUT',
                    url: form.attr('action'),
                    data: form.serialize(),
                    success: function(response) {
                        if (response.status === 'success') {
                            window.location.reload();
                        }
                    },
                    error: function(xhr) {
                        alert('Error updating exam. Please try again.');
                    }
                });
            }
        });
    </script>
@endpush

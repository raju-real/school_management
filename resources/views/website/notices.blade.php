@extends('layouts.app')
@section('title', 'Manage Notices')

@section('content')
    <div class="row">

        <!-- Add/Edit Form -->
        <div class="col-md-4">
            <div class="card admin-card">
                <div class="card-header bg-white py-3">
                    <h6 class="card-title text-success mb-0" id="formTitle"><i class="fas fa-plus-circle mr-2"></i> Add
                        Notice</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('website.notices.store') }}" method="POST" id="noticeForm"
                        enctype="multipart/form-data">
                        @csrf
                        <div id="methodContainer"></div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold small">Notice Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title"
                                class="form-control form-control-sm border-success" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold small">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" rows="4" class="form-control form-control-sm border-success"
                                required></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold small">PDF File (Optional)</label>
                            <input type="file" name="pdf_file" class="form-control-file form-control-sm" accept=".pdf">
                            <small class="text-muted">Max 5MB. Leave empty to keep existing during edit.</small>
                        </div>

                        <div class="form-group custom-control custom-switch mb-4">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active"
                                value="1" checked>
                            <label class="custom-control-label" for="is_active">Publish on Website</label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-sm btn-light d-none" id="cancelEdit"
                                onclick="resetForm()">Cancel</button>
                            <button type="submit" class="btn btn-sm btn-success w-100 font-weight-bold" id="submitBtn">
                                <i class="fas fa-save mr-1"></i> Save Notice
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- List -->
        <div class="col-md-8">
            <div class="card admin-card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h6 class="card-title text-primary mb-0"><i class="fas fa-bullhorn mr-2"></i> Published Notices</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="30%">Title</th>
                                    <th width="35%">Description</th>
                                    <th width="10%">Status</th>
                                    <th width="20%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($notices as $key => $notice)
                                    <tr>
                                        <td class="align-middle">{{ $key + 1 }}</td>
                                        <td class="align-middle font-weight-bold">{{ $notice->title }}</td>
                                        <td class="align-middle small">{{ Str::limit($notice->description, 50) }}</td>
                                        <td class="align-middle text-center">
                                            @if ($notice->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center">
                                            @if ($notice->pdf_file)
                                                <a href="{{ asset($notice->pdf_file) }}" target="_blank"
                                                    class="btn btn-sm btn-info" tooltip="View PDF">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                            @endif
                                            <button class="btn btn-sm btn-warning" onclick="editNotice({{ $notice }})"
                                                tooltip="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('website.notices.destroy', $notice->id) }}"
                                                method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" tooltip="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No notices found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('js')
    <script>
        function editNotice(notice) {
            let updateUrl = `{{ url('admin/website/notices') }}/${notice.id}`;
            $('#noticeForm').attr('action', updateUrl);
            $('#methodContainer').html('<input type="hidden" name="_method" value="PUT">');

            $('#title').val(notice.title);
            $('#description').val(notice.description);
            $('#is_active').prop('checked', notice.is_active == 1);

            $('#formTitle').html('<i class="fas fa-edit mr-2"></i> Edit Notice');
            $('#submitBtn').html('<i class="fas fa-sync mr-1"></i> Update Notice').removeClass('btn-success w-100')
                .addClass('btn-warning');
            $('#cancelEdit').removeClass('d-none');
        }

        function resetForm() {
            $('#noticeForm').attr('action', `{{ route('website.notices.store') }}`);
            $('#methodContainer').empty();
            $('#noticeForm')[0].reset();
            $('#is_active').prop('checked', true);

            $('#formTitle').html('<i class="fas fa-plus-circle mr-2"></i> Add Notice');
            $('#submitBtn').html('<i class="fas fa-save mr-1"></i> Save Notice').removeClass('btn-warning').addClass(
                'btn-success w-100');
            $('#cancelEdit').addClass('d-none');
        }
    </script>
@endpush

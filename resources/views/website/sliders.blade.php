@extends('layouts.app')
@section('title', 'Manage Sliders')

@section('content')
    <div class="row">

        <!-- Form Column -->
        <div class="col-md-4">
            <div class="card admin-card border-primary">
                <div class="card-header bg-white py-3 border-bottom border-primary">
                    <h6 class="card-title text-primary mb-0" id="formTitle"><i class="fas fa-plus-circle mr-2"></i> Add
                        Slider</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('website.sliders.store') }}" method="POST" id="sliderForm"
                        enctype="multipart/form-data">
                        @csrf
                        <div id="methodContainer"></div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold small text-muted">Title / Overlay Text <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="title" id="title"
                                class="form-control form-control-sm border-primary" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold small text-muted">Display Order <span
                                    class="text-danger">*</span></label>
                            <input type="number" name="order" id="order"
                                class="form-control form-control-sm border-primary" value="1" required min="1">
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold small text-muted">Slider Image (1200x400 Recommended) <span
                                    class="text-danger" id="imgReq">*</span></label>
                            <input type="file" name="image" id="imageInput"
                                class="form-control-file border p-1 rounded form-control-sm" accept="image/*" required>
                            <small class="text-info d-none" id="imgHint">Leave empty to keep existing banner.</small>
                        </div>

                        <div class="form-group custom-control custom-switch mb-4">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active"
                                value="1" checked>
                            <label class="custom-control-label font-weight-bold" for="is_active">Publish Live</label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-sm btn-light d-none font-weight-bold" id="cancelEdit"
                                onclick="resetForm()">Cancel</button>
                            <button type="submit" class="btn btn-sm btn-primary w-100 font-weight-bold" id="submitBtn">
                                <i class="fas fa-upload mr-1"></i> Upload Slider
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- List Column -->
        <div class="col-md-8">
            <div class="card admin-card">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h6 class="card-title text-primary mb-0"><i class="fas fa-images mr-2"></i> Website Sliders</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th width="10%">Order</th>
                                    <th width="20%">Preview</th>
                                    <th width="40%">Title</th>
                                    <th width="10%">Status</th>
                                    <th width="20%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($sliders as $slider)
                                    <tr>
                                        <td class="align-middle text-center font-weight-bold">{{ $slider->order }}</td>
                                        <td class="align-middle text-center">
                                            <img src="{{ asset($slider->image) }}" alt="{{ $slider->title }}"
                                                class="img-thumbnail" style="max-height: 50px;">
                                        </td>
                                        <td class="align-middle font-weight-bold">{{ $slider->title }}</td>
                                        <td class="align-middle text-center">
                                            @if ($slider->is_active)
                                                <span class="badge badge-success px-2 py-1">Active</span>
                                            @else
                                                <span class="badge badge-danger px-2 py-1">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-center">
                                            <button class="btn btn-sm btn-warning mb-1"
                                                onclick="editSlider({{ $slider }})" tooltip="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('website.sliders.destroy', $slider->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Delete this slider permanently?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger mb-1" tooltip="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="fas fa-image fa-3x mb-2 opacity-25 d-block"></i> No sliders added yet.
                                        </td>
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
        function editSlider(slider) {
            let updateUrl = `{{ url('admin/website/sliders') }}/${slider.id}`;
            $('#sliderForm').attr('action', updateUrl);
            $('#methodContainer').html('<input type="hidden" name="_method" value="PUT">');

            $('#title').val(slider.title);
            $('#order').val(slider.order);
            $('#is_active').prop('checked', slider.is_active == 1);

            $('#imageInput').prop('required', false);
            $('#imgReq').addClass('d-none');
            $('#imgHint').removeClass('d-none');

            $('#formTitle').html('<i class="fas fa-edit mr-2"></i> Edit Slider');
            $('#submitBtn').html('<i class="fas fa-sync mr-1"></i> Update Slider').removeClass('btn-primary w-100')
                .addClass('btn-warning');
            $('#cancelEdit').removeClass('d-none');
        }

        function resetForm() {
            $('#sliderForm').attr('action', `{{ route('website.sliders.store') }}`);
            $('#methodContainer').empty();
            $('#sliderForm')[0].reset();

            $('#imageInput').prop('required', true);
            $('#imgReq').removeClass('d-none');
            $('#imgHint').addClass('d-none');

            $('#is_active').prop('checked', true);

            $('#formTitle').html('<i class="fas fa-plus-circle mr-2"></i> Add Slider');
            $('#submitBtn').html('<i class="fas fa-upload mr-1"></i> Upload Slider').removeClass('btn-warning').addClass(
                'btn-primary w-100');
            $('#cancelEdit').addClass('d-none');
        }
    </script>
@endpush

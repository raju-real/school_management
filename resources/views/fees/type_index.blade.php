@extends('layouts.app')
@section('title', 'Fee Types')

@section('content')
    <div class="row">
        <!-- Add Fee Type -->
        <div class="col-md-4">
            <div class="card admin-card mb-4">
                <div class="card-header">
                    <h5 class="card-title text-primary"><i class="fas fa-plus-circle mr-2"></i> Add Fee Type</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('fees.types.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="font-weight-bold">Title / Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                placeholder="e.g. Monthly Class Fee, Sports Fee" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Optional description..."></textarea>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Default Amount</label>
                            <input type="number" name="default_amount" class="form-control" placeholder="0.00"
                                min="0" step="0.01">
                        </div>
                        <button type="submit" class="btn btn-primary-admin w-100 font-weight-bold">
                            <i class="fas fa-save mr-2"></i> Save Fee Type
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Fee Types List -->
        <div class="col-md-8">
            <div class="card admin-card">
                <div class="card-header">
                    <h5 class="card-title text-primary"><i class="fas fa-list mr-2"></i> Configured Fee Types</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th class="text-right">Default Amount</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($feeTypes as $type)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $type->name }}</strong></td>
                                        <td class="text-muted small">{{ $type->description ?? '-' }}</td>
                                        <td class="text-right font-weight-bold">
                                            {{ number_format($type->default_amount, 2) }}</td>
                                        <td class="text-center">
                                            @if ($type->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('fees.types.destroy', $type) }}" method="POST"
                                                onsubmit="return confirm('Delete {{ $type->name }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No fee types configured yet. Add one on the left.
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

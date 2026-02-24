@extends('layouts.app')
@section('title', 'Device List')
@push('css')
    <style>
        .conn-status {
            display: inline-block;
            font-size: 0.85rem;
            padding: 2px 8px;
            border-radius: 4px;
            margin-left: 5px;
        }

        .conn-status.success {
            background: #d4edda;
            color: #155724;
        }

        .conn-status.error {
            background: #f8d7da;
            color: #721c24;
        }

        .device-users-table th {
            font-size: 0.85rem;
        }

        .device-users-table td {
            font-size: 0.85rem;
        }

        .btn-device-action {
            padding: 3px 8px;
            font-size: 0.78rem;
            border-radius: 4px;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Device Management</h3>
        <a href="{{ route('devices.create') }}" class="btn btn-primary-admin text-white">
            <i class="fas fa-plus mr-2"></i> Add New
        </a>
    </div>

    {{-- Device List Card --}}
    <div class="card admin-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-microchip mr-2"></i>Device List</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Serial No</th>
                            <th>IP Address</th>
                            <th>Port</th>
                            <th>Device For</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($devices as $device)
                            <tr>
                                <td>{{ $loop->index + 1 }}</td>
                                <td>{{ $device->name ?? '' }}</td>
                                <td>{{ $device->serial_no ?? '' }}</td>
                                <td>{{ $device->ip_address ?? '' }}</td>
                                <td>{{ $device->device_port ?? '' }}</td>
                                <td>
                                    @if ($device->device_for == 'student_teacher')
                                        Student and Teacher
                                    @elseif($device->device_for == 'student')
                                        Student
                                    @elseif($device->device_for == 'teacher')
                                        Teacher
                                    @endif
                                </td>
                                <td>{!! showStatus($device->status) !!}</td>
                                <td class="text-nowrap">
                                    {{-- Test Connection --}}
                                    <button type="button"
                                        class="action-btn text-info btn-device-action btn-test-connection"
                                        data-device-id="{{ $device->id }}" data-device-name="{{ $device->name }}"
                                        {!! tooltip('Test Connection') !!}>
                                        <i class="fas fa-network-wired"></i>
                                    </button>

                                    {{-- View Users --}}
                                    <button type="button"
                                        class="action-btn text-success btn-device-action btn-device-users"
                                        data-device-id="{{ $device->id }}" data-device-name="{{ $device->name }}"
                                        {!! tooltip('View Device Users') !!}>
                                        <i class="fas fa-users"></i>
                                    </button>

                                    <a href="{{ route('devices.show', $device->id) }}" class="action-btn text-info"
                                        {!! tooltip('Show Details') !!}><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('devices.edit', $device->slug) }}" class="action-btn"
                                        {!! tooltip('Edit Device') !!}><i class="fas fa-edit"></i></a>
                                    <a {!! tooltip('Delete Device') !!} class="action-btn text-danger delete-data"
                                        data-id="{{ 'delete-device-' . $device->id }}" href="javascript:void(0);">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                    <a {!! tooltip('Delete Device Users') !!} class="action-btn text-danger delete-data"
                                        data-id="{{ 'delete-device-user-' . $device->id }}" href="javascript:void(0);">
                                        <i class="fas fa-eraser"></i>
                                    </a>
                                    <form id="delete-device-{{ $device->id }}"
                                        action="{{ route('devices.destroy', $device->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                    <form id="delete-device-user-{{ $device->id }}"
                                        action="{{ route('devices.remove-users', $device->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                    {{-- Inline connection result --}}
                                    <span id="conn-result-{{ $device->id }}"></span>
                                </td>
                            </tr>
                        @empty
                            <x-no-data-found />
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {!! $devices->links('pagination::bootstrap-4') !!}
            </div>
        </div>
    </div>

    {{-- Device Users Modal --}}
    <div class="modal fade" id="deviceUsersModal" tabindex="-1" role="dialog" aria-labelledby="deviceUsersModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white"
                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="modal-title" id="deviceUsersModalLabel">
                        <i class="fas fa-users mr-2"></i>Device Users
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    {{-- Loading State --}}
                    <div id="users-loading" class="text-center py-4">
                        <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                        <p class="mt-2 text-muted">Connecting to device & fetching users...</p>
                    </div>

                    {{-- Error State --}}
                    <div id="users-error" class="d-none">
                        <div class="alert alert-danger mb-0">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <span id="users-error-message"></span>
                        </div>
                    </div>

                    {{-- Success State --}}
                    <div id="users-content" class="d-none">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge badge-primary" style="font-size: 0.9rem;">
                                <i class="fas fa-microchip mr-1"></i> <span id="modal-device-name"></span>
                            </span>
                            <span class="badge badge-info" style="font-size: 0.9rem;">
                                Total Users: <strong id="modal-user-count">0</strong>
                            </span>
                        </div>

                        {{-- Search Box --}}
                        <div class="form-group mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                                <input type="text" id="user-search-input" class="form-control"
                                    placeholder="Search by UID, User ID or Name...">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm device-users-table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>UID</th>
                                        <th>User ID</th>
                                        <th>Name</th>
                                        <th>Role</th>
                                        <th>Card No</th>
                                    </tr>
                                </thead>
                                <tbody id="users-table-body">
                                </tbody>
                            </table>
                        </div>

                        {{-- No users message --}}
                        <div id="no-users-message" class="d-none text-center py-3">
                            <i class="fas fa-user-slash fa-2x text-muted"></i>
                            <p class="mt-2 text-muted">No users found on this device.</p>
                        </div>

                        {{-- Search no results --}}
                        <div id="search-no-results" class="d-none text-center py-3">
                            <i class="fas fa-search fa-2x text-muted"></i>
                            <p class="mt-2 text-muted">No users match your search.</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            // ===== Test Connection =====
            $(document).on('click', '.btn-test-connection', function() {
                var btn = $(this);
                var deviceId = btn.data('device-id');
                var resultSpan = $('#conn-result-' + deviceId);

                btn.prop('disabled', true);
                btn.html('<i class="fas fa-spinner fa-spin"></i>');
                resultSpan.html('');

                $.ajax({
                    url: '{{ url('test-connection') }}/' + deviceId,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    timeout: 15000,
                    success: function(response) {
                        if (response.status === 'success') {
                            resultSpan.html(
                                '<span class="conn-status success"><i class="fas fa-check-circle mr-1"></i>' +
                                response.message + '</span>');
                            Swal.fire({
                                icon: 'success',
                                title: 'Connected!',
                                text: response.message,
                                timer: 3000,
                                showConfirmButton: false
                            });
                        } else {
                            resultSpan.html(
                                '<span class="conn-status error"><i class="fas fa-times-circle mr-1"></i>Failed</span>'
                                );
                            Swal.fire({
                                icon: 'error',
                                title: 'Connection Failed',
                                text: response.message,
                            });
                        }
                    },
                    error: function(xhr) {
                        resultSpan.html(
                            '<span class="conn-status error"><i class="fas fa-times-circle mr-1"></i>Error</span>'
                            );
                        Swal.fire({
                            icon: 'error',
                            title: 'Request Error',
                            text: 'Could not reach the server. Please try again.',
                        });
                    },
                    complete: function() {
                        btn.prop('disabled', false);
                        btn.html('<i class="fas fa-network-wired"></i>');
                    }
                });
            });

            // ===== Device Users =====
            var allDeviceUsers = [];

            $(document).on('click', '.btn-device-users', function() {
                var deviceId = $(this).data('device-id');
                var deviceName = $(this).data('device-name');
                allDeviceUsers = [];

                // Reset modal states
                $('#users-loading').removeClass('d-none');
                $('#users-error').addClass('d-none');
                $('#users-content').addClass('d-none');
                $('#no-users-message').addClass('d-none');
                $('#search-no-results').addClass('d-none');
                $('#users-table-body').empty();
                $('#user-search-input').val('');
                $('#deviceUsersModalLabel').html('<i class="fas fa-users mr-2"></i>Device Users — ' +
                    deviceName);

                $('#deviceUsersModal').modal('show');

                $.ajax({
                    url: '{{ url('device-users') }}/' + deviceId,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    timeout: 30000,
                    success: function(response) {
                        $('#users-loading').addClass('d-none');

                        if (response.status === 'success') {
                            $('#modal-device-name').text(response.device_name);
                            $('#modal-user-count').text(response.total);
                            allDeviceUsers = response.users;

                            if (response.users.length === 0) {
                                $('#users-content').removeClass('d-none');
                                $('#no-users-message').removeClass('d-none');
                                return;
                            }

                            renderUserTable(allDeviceUsers);
                            $('#users-content').removeClass('d-none');
                        } else {
                            $('#users-error-message').text(response.message);
                            $('#users-error').removeClass('d-none');
                        }
                    },
                    error: function(xhr) {
                        $('#users-loading').addClass('d-none');
                        $('#users-error-message').text(
                            'Could not reach the server. Please check your network and try again.'
                            );
                        $('#users-error').removeClass('d-none');
                    }
                });
            });

            // Render user table helper
            function renderUserTable(users) {
                var tbody = '';
                $.each(users, function(index, user) {
                    tbody += '<tr>';
                    tbody += '<td>' + (index + 1) + '</td>';
                    tbody += '<td>' + user.uid + '</td>';
                    tbody += '<td><strong>' + user.userid + '</strong></td>';
                    tbody += '<td>' + user.name + '</td>';
                    tbody += '<td>' + (user.role === 'Admin' ?
                        '<span class="badge badge-danger">Admin</span>' :
                        '<span class="badge badge-secondary">User</span>') + '</td>';
                    tbody += '<td>' + (user.cardno || '—') + '</td>';
                    tbody += '</tr>';
                });
                $('#users-table-body').html(tbody);
            }

            // Search / Filter users
            $(document).on('keyup', '#user-search-input', function() {
                var keyword = $(this).val().toLowerCase().trim();
                $('#search-no-results').addClass('d-none');

                if (keyword === '') {
                    renderUserTable(allDeviceUsers);
                    return;
                }

                var filtered = allDeviceUsers.filter(function(user) {
                    return (
                        String(user.uid).toLowerCase().indexOf(keyword) !== -1 ||
                        String(user.userid).toLowerCase().indexOf(keyword) !== -1 ||
                        String(user.name).toLowerCase().indexOf(keyword) !== -1
                    );
                });

                if (filtered.length === 0) {
                    $('#users-table-body').empty();
                    $('#search-no-results').removeClass('d-none');
                } else {
                    renderUserTable(filtered);
                }
            });

            // Clear search when modal closes
            $('#deviceUsersModal').on('hidden.bs.modal', function() {
                allDeviceUsers = [];
                $('#user-search-input').val('');
            });
        });
    </script>
@endpush

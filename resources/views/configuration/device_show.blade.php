@extends('layouts.app')
@section('title', 'Device Details')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Device Management</h3>
        <a href="{{ route('devices.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Back to
            List</a>
    </div>
    <div class="card admin-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-microchip mr-2"></i>Device Details: {{ $device->name }}</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th style="width: 200px;">Name</th>
                                    <td>{{ $device->name }}</td>
                                </tr>
                                <tr>
                                    <th>Serial No</th>
                                    <td>{{ $device->serial_no }}</td>
                                </tr>
                                <tr>
                                    <th>IP Address</th>
                                    <td>{{ $device->ip_address }}</td>
                                </tr>
                                <tr>
                                    <th>Port</th>
                                    <td>{{ $device->device_port }}</td>
                                </tr>
                                <tr>
                                    <th>Comm Key</th>
                                    <td>{{ $device->comm_key }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th>Status</th>
                                    <td>{!! showStatus($device->status) !!}</td>
                                </tr>
                                <tr>
                                    <th>Device For</th>
                                    <td>
                                        @if ($device->device_for == 'student_teacher')
                                            Student and Teacher
                                        @elseif($device->device_for == 'student')
                                            Student
                                        @elseif($device->device_for == 'teacher')
                                            Teacher
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $device->created_at->format('d M, Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At</th>
                                    <td>{{ $device->updated_at->format('d M, Y h:i A') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <h5 class="mb-3">Actions</h5>
                <div class="d-flex" style="gap: 10px;">
                    <button type="button" class="btn btn-info text-white btn-test-conn"
                        data-device-id="{{ $device->id }}">
                        <i class="fas fa-network-wired mr-1"></i> Test Connection
                    </button>
                    <button type="button" class="btn btn-success text-white btn-view-users"
                        data-device-id="{{ $device->id }}" data-device-name="{{ $device->name }}">
                        <i class="fas fa-users mr-1"></i> View Device Users
                    </button>
                </div>
                <div id="conn-result" class="mt-2"></div>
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
                    <div id="users-loading" class="text-center py-4">
                        <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                        <p class="mt-2 text-muted">Connecting to device & fetching users...</p>
                    </div>
                    <div id="users-error" class="d-none">
                        <div class="alert alert-danger mb-0">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <span id="users-error-message"></span>
                        </div>
                    </div>
                    <div id="users-content" class="d-none">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge badge-primary" style="font-size: 0.9rem;">
                                <i class="fas fa-microchip mr-1"></i> <span id="modal-device-name"></span>
                            </span>
                            <span class="badge badge-info" style="font-size: 0.9rem;">
                                Total Users: <strong id="modal-user-count">0</strong>
                            </span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-sm">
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
                                <tbody id="users-table-body"></tbody>
                            </table>
                        </div>
                        <div id="no-users-message" class="d-none text-center py-3">
                            <i class="fas fa-user-slash fa-2x text-muted"></i>
                            <p class="mt-2 text-muted">No users found on this device.</p>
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

            // Test Connection
            $('.btn-test-conn').on('click', function() {
                var btn = $(this);
                var deviceId = btn.data('device-id');
                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Testing...');
                $('#conn-result').html('');

                $.ajax({
                    url: '{{ url('test-connection') }}/' + deviceId,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    dataType: 'json',
                    timeout: 15000,
                    success: function(res) {
                        if (res.status === 'success') {
                            $('#conn-result').html(
                                '<div class="alert alert-success"><i class="fas fa-check-circle mr-1"></i> ' +
                                res.message + '</div>');
                        } else {
                            $('#conn-result').html(
                                '<div class="alert alert-danger"><i class="fas fa-times-circle mr-1"></i> ' +
                                res.message + '</div>');
                        }
                    },
                    error: function() {
                        $('#conn-result').html(
                            '<div class="alert alert-danger"><i class="fas fa-times-circle mr-1"></i> Server error. Try again.</div>'
                            );
                    },
                    complete: function() {
                        btn.prop('disabled', false).html(
                            '<i class="fas fa-network-wired mr-1"></i> Test Connection');
                    }
                });
            });

            // View Users
            $('.btn-view-users').on('click', function() {
                var deviceId = $(this).data('device-id');
                var deviceName = $(this).data('device-name');

                $('#users-loading').removeClass('d-none');
                $('#users-error').addClass('d-none');
                $('#users-content').addClass('d-none');
                $('#no-users-message').addClass('d-none');
                $('#users-table-body').empty();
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
                    success: function(res) {
                        $('#users-loading').addClass('d-none');
                        if (res.status === 'success') {
                            $('#modal-device-name').text(res.device_name);
                            $('#modal-user-count').text(res.total);
                            if (res.users.length === 0) {
                                $('#users-content').removeClass('d-none');
                                $('#no-users-message').removeClass('d-none');
                                return;
                            }
                            var tbody = '';
                            $.each(res.users, function(i, u) {
                                tbody += '<tr><td>' + (i + 1) + '</td><td>' + u.uid +
                                    '</td><td><strong>' + u.userid +
                                    '</strong></td><td>' + u.name + '</td>';
                                tbody += '<td>' + (u.role === 'Admin' ?
                                    '<span class="badge badge-danger">Admin</span>' :
                                    '<span class="badge badge-secondary">User</span>'
                                    ) + '</td>';
                                tbody += '<td>' + (u.cardno || '—') + '</td></tr>';
                            });
                            $('#users-table-body').html(tbody);
                            $('#users-content').removeClass('d-none');
                        } else {
                            $('#users-error-message').text(res.message);
                            $('#users-error').removeClass('d-none');
                        }
                    },
                    error: function() {
                        $('#users-loading').addClass('d-none');
                        $('#users-error-message').text(
                            'Could not reach the server. Please try again.');
                        $('#users-error').removeClass('d-none');
                    }
                });
            });
        });
    </script>
@endpush

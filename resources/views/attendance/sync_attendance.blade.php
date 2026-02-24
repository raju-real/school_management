@extends('layouts.app')
@section('title', 'Sync Attendance')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3>Sync Attendance</h3>
    </div>

    <div class="card admin-card">
        <div class="card-header">
            <h5 class="card-title"><i class="fas fa-sync-alt mr-2"></i>Sync Attendance from Device</h5>
        </div>
        <div class="card-body">
            <form id="sync-attendance-form">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="font-weight-bold">Date {!! starSign() !!}</label>
                            <div class="input-clearable position-relative">
                                <input type="text" name="sync_date" id="sync_date" class="form-control datepicker"
                                    value="{{ date('Y-m-d') }}" placeholder="Select date" autocomplete="off" readonly>
                                <span class="clear-btn" onclick="document.getElementById('sync_date').value='';">×</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="font-weight-bold">Device</label>
                            <select name="device_id" id="sync_device_id" class="form-control select2">
                                <option value="all">All Devices</option>
                                @foreach (\App\Models\Device::where('status', 'active')->get() as $device)
                                    <option value="{{ $device->id }}">
                                        {{ $device->name }} ({{ $device->ip_address }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-group w-100">
                            <button type="submit" class="btn btn-success w-100" id="btn-sync-attendance">
                                <i class="fas fa-sync-alt mr-1"></i> Sync Attendance
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            <div id="sync-result" class="mt-2"></div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            $('#sync-attendance-form').on('submit', function(e) {
                e.preventDefault();

                var syncDate = $('#sync_date').val();
                if (!syncDate) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Date Required',
                        text: 'Please select a date to sync attendance.'
                    });
                    return;
                }

                var deviceId = $('#sync_device_id').val();
                var btn = $('#btn-sync-attendance');

                btn.prop('disabled', true);
                btn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Syncing...');
                $('#sync-result').html('');

                $.ajax({
                    url: '{{ route('devices.sync-attendance') }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    data: {
                        sync_date: syncDate,
                        device_id: deviceId
                    },
                    dataType: 'json',
                    timeout: 60000,
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#sync-result').html(
                                '<div class="alert alert-success">' +
                                '<i class="fas fa-check-circle mr-1"></i> ' + response
                                .message +
                                '</div>'
                            );
                            Swal.fire({
                                icon: 'success',
                                title: 'Synced!',
                                text: response.message,
                                timer: 4000,
                                showConfirmButton: false
                            });
                        } else {
                            $('#sync-result').html(
                                '<div class="alert alert-danger">' +
                                '<i class="fas fa-times-circle mr-1"></i> ' + response
                                .message +
                                '</div>'
                            );
                            Swal.fire({
                                icon: 'error',
                                title: 'Sync Failed',
                                text: response.message,
                            });
                        }
                    },
                    error: function(xhr) {
                        var errMsg = 'Could not reach the server. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errMsg = xhr.responseJSON.message;
                        }
                        $('#sync-result').html(
                            '<div class="alert alert-danger">' +
                            '<i class="fas fa-times-circle mr-1"></i> ' + errMsg +
                            '</div>'
                        );
                        Swal.fire({
                            icon: 'error',
                            title: 'Request Error',
                            text: errMsg,
                        });
                    },
                    complete: function() {
                        btn.prop('disabled', false);
                        btn.html('<i class="fas fa-sync-alt mr-1"></i> Sync Attendance');
                    }
                });
            });
        });
    </script>
@endpush

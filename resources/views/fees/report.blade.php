@extends('layouts.app')
@section('title', 'Fee Collection Report')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card admin-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title text-primary mb-0"><i class="fas fa-chart-bar mr-2"></i> Fee Collection Report</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('fees.report.index') }}" method="GET">
                        <div class="row bg-light p-3 rounded border">
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">From Date</label>
                                    <div class="input-clearable">
                                        <input type="text" name="from_date" id="from_date"
                                            class="form-control flat_datepicker" value="{{ $from }}" required>
                                        <span class="clear-btn" onclick="document.getElementById('from_date').value='';">
                                            <i class="fa fa-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">To Date</label>
                                    <div class="input-clearable">
                                        <input type="text" name="to_date" id="to_date"
                                            class="form-control flat_datepicker" value="{{ $to }}" required>
                                        <span class="clear-btn" onclick="document.getElementById('to_date').value='';">
                                            <i class="fa fa-calendar"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Fee Type (Optional)</label>
                                    <select name="fee_type_id" class="form-control select2">
                                        <option value="">All Fee Types</option>
                                        @foreach ($feeTypes as $type)
                                            <option value="{{ $type->id }}"
                                                {{ request('fee_type_id') == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group mb-0">
                                    <label class="font-weight-bold">Status</label>
                                    <select name="payment_status" class="form-control select2">
                                        <option value="">All</option>
                                        <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>
                                            Paid</option>
                                        <option value="due" {{ request('payment_status') == 'due' ? 'selected' : '' }}>
                                            Due</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary-admin w-100 font-weight-bold">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if ($collections->count() > 0)
                <div class="card admin-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 font-weight-bold">
                            Results: {{ $from }} &rarr; {{ $to }}
                            <span class="badge badge-light border ml-2">{{ $collections->count() }} records</span>
                        </h6>
                        <div>
                            <span class="badge badge-success px-3 py-2">Total Collected:
                                <strong>{{ number_format($total, 2) }}</strong></span>
                            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary ml-2"><i
                                    class="fas fa-print mr-1"></i> Print</button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Student</th>
                                        <th>Class / Section</th>
                                        <th>Fee Type</th>
                                        <th class="text-right">Amount</th>
                                        <th class="text-right">Extra</th>
                                        <th class="text-right">Total</th>
                                        <th>Transaction ID</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($collections as $col)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ \Carbon\Carbon::parse($col->collection_date)->format('d M Y') }}</td>
                                            <td>
                                                <strong>{{ $col->student->full_name }}</strong><br>
                                                <small class="text-muted">{{ $col->student->student_id }}</small>
                                            </td>
                                            <td>
                                                {{ $col->student->schoolClass->name ?? '-' }}
                                                @if ($col->student->section)
                                                    / {{ $col->student->section->name }}
                                                @endif
                                            </td>
                                            <td>{{ $col->feeType->name }}</td>
                                            <td class="text-right">{{ number_format($col->amount, 2) }}</td>
                                            <td class="text-right text-danger">
                                                {{ $col->extra_amount > 0 ? '+' . number_format($col->extra_amount, 2) : '-' }}
                                            </td>
                                            <td class="text-right font-weight-bold">
                                                {{ number_format($col->amount + $col->extra_amount, 2) }}</td>
                                            <td>
                                                @if ($col->transaction_id)
                                                    <span
                                                        class="badge badge-light border text-monospace">{{ $col->transaction_id }}</span>
                                                @else
                                                    <span class="text-muted small">Due / No TX</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($col->payment_status === 'paid')
                                                    <span class="badge badge-success">Paid</span>
                                                @else
                                                    <span class="badge badge-warning text-dark">Due</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-light font-weight-bold">
                                    <tr>
                                        <td colspan="5" class="text-right">Grand Total (Paid):</td>
                                        <td class="text-right">
                                            {{ number_format($collections->where('payment_status', 'paid')->sum('amount'), 2) }}
                                        </td>
                                        <td class="text-right text-danger">
                                            +{{ number_format($collections->where('payment_status', 'paid')->sum('extra_amount'), 2) }}
                                        </td>
                                        <td class="text-right text-success">{{ number_format($total, 2) }}</td>
                                        <td colspan="2"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            @elseif(request()->filled('from_date'))
                <div class="card border-0 shadow-none">
                    <div class="card-body text-center text-muted py-5">
                        <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                        <h4>No Records Found</h4>
                        <p>No fee collections in this date range for the selected criteria.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <style>
        @media print {

            nav,
            form,
            .btn,
            .card-header .btn {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
@endsection

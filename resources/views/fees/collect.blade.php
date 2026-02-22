@extends('layouts.app')
@section('title', 'Collect Fee')

@section('content')
    <div class="row">
        <!-- LEFT: Search + Student Info + Form -->
        <div class="col-md-4">

            {{-- SEARCH CARD --}}
            <div class="card admin-card mb-3">
                <div class="card-header bg-white">
                    <h5 class="card-title text-primary mb-0"><i class="fas fa-search mr-2"></i> Find Student</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('fees.collect.index') }}" method="GET">

                        {{-- By Student ID --}}
                        <p class="text-muted small mb-1 font-weight-bold">Option 1: Search by Student ID</p>
                        <div class="input-group mb-3">
                            <input type="text" name="student_id" class="form-control" value="{{ $student_id }}"
                                placeholder="e.g. STU20260001">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </div>

                        <div class="divider text-center text-muted small mb-2">— OR —</div>

                        {{-- By Class + Roll --}}
                        <p class="text-muted small mb-1 font-weight-bold">Option 2: Search by Class & Roll</p>
                        <div class="form-group mb-2">
                            <select name="class_id" id="class_id" class="form-control select2">
                                <option value="">Select Class</option>
                                @foreach (\App\Models\SchoolClass::orderBy('numeric_value')->get() as $class)
                                    <option value="{{ $class->id }}" {{ $class_id == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <select name="section_id" id="section_id" class="form-control select2">
                                <option value="">Select Section (Optional)</option>
                                @if ($class_id)
                                    @foreach (\App\Models\Section::where('class_id', $class_id)->orderBy('name')->get() as $sec)
                                        <option value="{{ $sec->id }}"
                                            {{ request('section_id') == $sec->id ? 'selected' : '' }}>{{ $sec->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="input-group mb-3">
                            <input type="text" name="roll" class="form-control" value="{{ $roll }}"
                                placeholder="Roll No">
                            <div class="input-group-append">
                                <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i>
                                    Find</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if ($studentDetails)
                {{-- STUDENT INFO CARD --}}
                <div class="card admin-card mb-3">
                    <div class="card-header bg-white">
                        <h6 class="mb-0 font-weight-bold"><i class="fas fa-user-graduate mr-2 text-primary"></i> Student
                            Details</h6>
                    </div>
                    <div class="card-body text-center py-3">
                        @if ($studentDetails->photo)
                            <img src="{{ asset('storage/' . $studentDetails->photo) }}"
                                class="rounded-circle border img-fluid mb-2"
                                style="width:70px;height:70px;object-fit:cover;">
                        @else
                            <div class="rounded-circle bg-light border d-inline-flex align-items-center justify-content-center mb-2"
                                style="width:70px;height:70px;"><i class="fas fa-user fa-2x text-secondary"></i></div>
                        @endif
                        <h5 class="mb-0 font-weight-bold">{{ $studentDetails->full_name }}</h5>
                        <p class="text-muted small mb-2">{{ $studentDetails->student_id }}</p>
                        <table class="table table-sm table-borderless text-left mb-0 mt-1">
                            <tr>
                                <td class="text-muted py-0" width="45%">Class</td>
                                <td class="font-weight-bold py-0">{{ $studentDetails->schoolClass->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted py-0">Section</td>
                                <td class="font-weight-bold py-0">{{ $studentDetails->section->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted py-0">Roll</td>
                                <td class="font-weight-bold py-0">{{ $studentDetails->roll }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- COLLECT FEE FORM --}}
                <div class="card admin-card border-left-primary">
                    <div class="card-header bg-white">
                        <h6 class="mb-0 font-weight-bold text-primary"><i class="fas fa-money-bill-wave mr-2"></i> Collect /
                            Record Fee</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('fees.collect.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $studentDetails->id }}">

                            <div class="form-group">
                                <label class="font-weight-bold">Fee Type <span class="text-danger">*</span></label>
                                <select name="fee_type_id" class="form-control select2" required>
                                    <option value="">Select Fee Type</option>
                                    @foreach ($feeTypes as $type)
                                        <option value="{{ $type->id }}" data-amount="{{ $type->default_amount }}">
                                            {{ $type->name }} ({{ number_format($type->default_amount, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Base Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="number" name="amount" id="fee_amount" class="form-control"
                                            step="0.01" min="0" required placeholder="0.00">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Extra / Fine</label>
                                        <input type="number" name="extra_amount" class="form-control" step="0.01"
                                            min="0" placeholder="0.00" value="0">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Payment Status <span class="text-danger">*</span></label>
                                <div class="btn-group btn-group-toggle d-flex" data-toggle="buttons">
                                    <label class="btn btn-outline-success active flex-fill">
                                        <input type="radio" name="payment_status" value="paid" checked>
                                        <i class="fas fa-check-circle mr-1"></i> Paid
                                    </label>
                                    <label class="btn btn-outline-warning flex-fill">
                                        <input type="radio" name="payment_status" value="due">
                                        <i class="fas fa-hourglass-half mr-1"></i> Due
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Collection Date <span class="text-danger">*</span></label>
                                <div class="input-clearable">
                                    <input type="text" name="collection_date" id="collection_date"
                                        class="form-control flat_datepicker" value="{{ date('Y-m-d') }}" required>
                                    <span class="clear-btn"
                                        onclick="document.getElementById('collection_date').value='';">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Academic Year</label>
                                <input type="text" name="academic_year" class="form-control"
                                    placeholder="e.g. 2025-2026" value="{{ date('Y') . '-' . (date('Y') + 1) }}">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Note</label>
                                <textarea name="note" class="form-control" rows="2" placeholder="Optional note..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100 font-weight-bold">
                                <i class="fas fa-save mr-2"></i> Save Record
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        <!-- RIGHT: History -->
        <div class="col-md-8">
            @if ($studentDetails)
                <div class="card admin-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title text-primary mb-0"><i class="fas fa-history mr-2"></i> Fee Collection
                            History</h5>
                        <span class="badge badge-light border text-dark px-3 py-2">
                            Total Paid: <strong
                                class="text-success">{{ number_format($collections->where('payment_status', 'paid')->sum(fn($c) => $c->amount + $c->extra_amount), 2) }}</strong>
                        </span>
                    </div>
                    <div class="card-body p-0">
                        @if ($collections->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Date</th>
                                            <th>Fee Type</th>
                                            <th class="text-right">Amount</th>
                                            <th class="text-right">Extra</th>
                                            <th>Transaction ID</th>
                                            <th class="text-center">Status</th>
                                            <th>Note</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($collections as $col)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td class="text-nowrap">
                                                    {{ \Carbon\Carbon::parse($col->collection_date)->format('d M Y') }}
                                                </td>
                                                <td><strong>{{ $col->feeType->name }}</strong></td>
                                                <td class="text-right font-weight-bold">
                                                    {{ number_format($col->amount, 2) }}</td>
                                                <td class="text-right text-danger small">
                                                    {{ $col->extra_amount > 0 ? '+' . number_format($col->extra_amount, 2) : '-' }}
                                                </td>
                                                <td>
                                                    @if ($col->transaction_id)
                                                        <span
                                                            class="badge badge-light border text-monospace font-weight-bold px-2">{{ $col->transaction_id }}</span>
                                                    @else
                                                        <span class="text-muted small">—</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if ($col->payment_status === 'paid')
                                                        <span class="badge badge-success px-2">Paid</span>
                                                    @else
                                                        <span class="badge badge-warning text-dark px-2">Due</span>
                                                    @endif
                                                </td>
                                                <td class="small text-muted">{{ $col->note ?? '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-5 text-center text-muted">
                                <i class="fas fa-receipt fa-3x mb-3 opacity-25 d-block"></i>
                                <h5>No fee records yet</h5>
                                <p class="mb-0">Use the form on the left to record fees for this student.</p>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="d-flex align-items-center justify-content-center h-100" style="min-height:350px;">
                    <div class="text-center text-muted">
                        <i class="fas fa-search-dollar fa-4x mb-3 d-block opacity-25"></i>
                        <h4>Search a Student</h4>
                        <p>Use Student ID <strong>or</strong> Class + Roll on the left to view and record fees.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // Auto-fill base amount from fee type default
            $('select[name="fee_type_id"]').on('change', function() {
                var amount = $(this).find('option:selected').data('amount');
                if (amount !== undefined && amount !== '') {
                    $('#fee_amount').val(parseFloat(amount).toFixed(2));
                }
            });
        });
    </script>
@endpush

@extends('layouts.app')
@section('title', 'Collect Fee')

@section('content')
    <div class="row">
        <!-- LEFT: Search + Student Info + Form -->
        <div class="col-md-4">

            {{-- SEARCH CARD --}}
            <div class="card admin-card mb-2">
                <div class="card-header bg-white py-2">
                    <h6 class="card-title text-primary mb-0"><i class="fas fa-search mr-2"></i> Find Student</h6>
                </div>
                <div class="card-body py-2">
                    <form action="{{ route('fees.collect.index') }}" method="GET">
                        <div class="form-group mb-2">
                            <label class="font-weight-bold small mb-1">Search via Student ID</label>
                            <input type="text" name="student_id" class="form-control form-control-sm"
                                value="{{ $student_id }}" placeholder="ex. STU2026...">
                        </div>
                        <div class="text-center font-weight-bold small text-muted my-2">-- OR VIA --</div>
                        <div class="form-group mb-2">
                            <label class="font-weight-bold small mb-1">Class</label>
                            <select name="class_id" id="class_id" class="form-control form-control-sm">
                                <option value="">Select Class</option>
                                @foreach (\App\Models\SchoolClass::orderBy('numeric_value')->get() as $class)
                                    <option value="{{ $class->id }}" {{ $class_id == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">
                                <label class="font-weight-bold small mb-1">Section</label>
                                <select name="section_id" id="section_id" class="form-control form-control-sm">
                                    <option value="">Select Section</option>
                                    @if ($class_id)
                                        @foreach (\App\Models\Section::where('class_id', $class_id)->get() as $sec)
                                            <option value="{{ $sec->id }}"
                                                {{ $section_id == $sec->id ? 'selected' : '' }}>
                                                {{ $sec->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="font-weight-bold small mb-1">Roll</label>
                                <input type="text" name="roll" class="form-control form-control-sm"
                                    value="{{ $roll }}" placeholder="Roll">
                            </div>
                        </div>
                        <button class="btn btn-primary btn-sm w-100 font-weight-bold" type="submit">
                            <i class="fas fa-search mr-1"></i> Locate Student
                        </button>
                    </form>
                </div>
            </div>

            @if ($studentDetails)
                {{-- STUDENT INFO CARD --}}
                <div class="card admin-card mb-2">
                    <div class="card-body py-2 d-flex align-items-center">
                        @if ($studentDetails->photo)
                            <img src="{{ asset('storage/' . $studentDetails->photo) }}"
                                class="rounded-circle border img-fluid mr-3"
                                style="width:50px;height:50px;object-fit:cover;">
                        @else
                            <div class="rounded-circle bg-light border d-inline-flex align-items-center justify-content-center mr-3"
                                style="width:50px;height:50px;"><i class="fas fa-user text-secondary"></i></div>
                        @endif
                        <div>
                            <h6 class="mb-0 font-weight-bold">{{ $studentDetails->full_name }}
                                ({{ $studentDetails->student_id }})</h6>
                            <span class="text-muted small">
                                Class: <strong>{{ $studentDetails->schoolClass->name ?? '-' }}</strong> |
                                Sec: <strong>{{ $studentDetails->section->name ?? '-' }}</strong> |
                                Roll: <strong>{{ $studentDetails->roll }}</strong>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- COLLECT FEE FORM --}}
                <div class="card admin-card border-left-primary">
                    <div class="card-header bg-white py-2">
                        <h6 class="mb-0 font-weight-bold text-primary"><i class="fas fa-money-bill-wave mr-2"></i> Record
                            Fee</h6>
                    </div>
                    <div class="card-body py-2">
                        <form action="{{ route('fees.collect.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $studentDetails->id }}">

                            <div class="row">
                                <div class="col-md-7 form-group mb-2">
                                    <label class="font-weight-bold small mb-1">Fee Type <span
                                            class="text-danger">*</span></label>
                                    <select name="fee_type_id" class="form-control form-control-sm select2" required>
                                        <option value="">Select Fee Type</option>
                                        @foreach ($feeTypes as $type)
                                            <option value="{{ $type->id }}" data-amount="{{ $type->default_amount }}">
                                                {{ $type->name }} ({{ number_format($type->default_amount, 2) }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5 form-group mb-2">
                                    <label class="font-weight-bold small mb-1">Date <span
                                            class="text-danger">*</span></label>
                                    <div class="input-clearable">
                                        <input type="text" name="collection_date" id="collection_date"
                                            class="form-control form-control-sm flat_datepicker"
                                            value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-4 form-group mb-2">
                                    <label class="font-weight-bold small mb-1">Base <span
                                            class="text-danger">*</span></label>
                                    <input type="number" name="amount" id="fee_amount"
                                        class="form-control form-control-sm fee-calc" step="0.01" min="0" required
                                        placeholder="0.00">
                                </div>
                                <div class="col-4 form-group mb-2">
                                    <label class="font-weight-bold small mb-1">Extra/Fine</label>
                                    <input type="number" name="extra_amount" id="extra_amount"
                                        class="form-control form-control-sm fee-calc" step="0.01" min="0"
                                        value="0">
                                </div>
                                <div class="col-4 form-group mb-2">
                                    <label class="font-weight-bold small mb-1">Waiver (Dis)</label>
                                    <input type="number" name="waiver" id="waiver"
                                        class="form-control form-control-sm fee-calc" step="0.01" min="0"
                                        value="0">
                                </div>
                            </div>

                            <div class="row bg-light rounded px-2 py-1 align-items-center mb-2 mx-0 border">
                                <div class="col-6">
                                    <span class="font-weight-bold text-muted small">Total Payable:</span>
                                </div>
                                <div class="col-6 text-right">
                                    <h5 class="mb-0 text-primary font-weight-bold" id="total_payable">0.00</h5>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-7 form-group mb-2">
                                    <label class="font-weight-bold small mb-1">Payment Status <span
                                            class="text-danger">*</span></label>
                                    <div class="btn-group btn-group-sm btn-group-toggle d-flex" data-toggle="buttons">
                                        <label class="btn btn-outline-success active flex-fill">
                                            <input type="radio" name="payment_status" value="paid" checked> Paid
                                        </label>
                                        <label class="btn btn-outline-warning flex-fill">
                                            <input type="radio" name="payment_status" value="due"> Due
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-5 form-group mb-2">
                                    <label class="font-weight-bold small mb-1">Session</label>
                                    <input type="text" name="academic_year" class="form-control form-control-sm"
                                        value="{{ date('Y') . '-' . (date('Y') + 1) }}">
                                </div>
                            </div>

                            <div class="form-group mb-2">
                                <label class="font-weight-bold small mb-1">Note</label>
                                <input type="text" name="note" class="form-control form-control-sm"
                                    placeholder="Optional info...">
                            </div>

                            <button type="submit" class="btn btn-success btn-sm w-100 font-weight-bold mt-2">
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
                    <div class="card-header d-flex justify-content-between align-items-center border-bottom-0 py-2">
                        <h6 class="card-title text-primary mb-0"><i class="fas fa-history mr-2"></i> Fee History</h6>
                        <span class="badge badge-light border text-dark px-2 py-1">
                            Total Paid: <strong
                                class="text-success">{{ number_format($collections->where('payment_status', 'paid')->sum(fn($c) => $c->amount + $c->extra_amount - $c->waiver), 2) }}</strong>
                        </span>
                    </div>
                    <div class="card-body p-0">
                        @if ($collections->count() > 0)
                            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                                <table class="table table-striped table-hover table-sm mb-0 text-sm">
                                    <thead class="bg-light sticky-top">
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th class="text-right">Base</th>
                                            <th class="text-right">Extra</th>
                                            <th class="text-right">Waiver</th>
                                            <th class="text-right">Total</th>
                                            <th class="text-center">Status</th>
                                            <th>Collector</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($collections as $col)
                                            @php
                                                $total = clone $col;
                                                $totalAmt = $total->amount + $total->extra_amount - $total->waiver;
                                            @endphp
                                            <tr>
                                                <td class="text-nowrap small">
                                                    {{ \Carbon\Carbon::parse($col->collection_date)->format('dM,y') }}</td>
                                                <td class="small font-weight-bold">{{ $col->feeType->name }}</td>
                                                <td class="text-right small">{{ floatval($col->amount) }}</td>
                                                <td class="text-right text-danger small">
                                                    +{{ floatval($col->extra_amount) }}</td>
                                                <td class="text-right text-success small">-{{ floatval($col->waiver) }}
                                                </td>
                                                <td class="text-right font-weight-bold text-primary">
                                                    {{ number_format($totalAmt, 2) }}</td>
                                                <td class="text-center">
                                                    @if ($col->payment_status === 'paid')
                                                        <span class="badge badge-success px-1"
                                                            title="TX: {{ $col->transaction_id }}">Paid</span>
                                                    @else
                                                        <span class="badge badge-warning text-dark px-1">Due</span>
                                                    @endif
                                                </td>
                                                <td class="small text-muted">{{ $col->collector->name ?? 'Admin' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-4 text-center text-muted">
                                <i class="fas fa-receipt fa-2x mb-2 opacity-25 d-block"></i>
                                <p class="mb-0 small">No fee records yet.</p>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <div class="d-flex align-items-center justify-content-center h-100" style="min-height:350px;">
                    <div class="text-center text-muted">
                        <i class="fas fa-search-dollar fa-3x mb-3 d-block opacity-25"></i>
                        <h5>Search a Student</h5>
                        <p class="small">Search on the left to record fees.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            function calcTotal() {
                let base = parseFloat($('#fee_amount').val()) || 0;
                let extra = parseFloat($('#extra_amount').val()) || 0;
                let waiver = parseFloat($('#waiver').val()) || 0;

                let total = base + extra - waiver;
                if (total < 0) total = 0;

                $('#total_payable').text(total.toFixed(2));
            }

            $('.fee-calc').on('input change', calcTotal);

            // Auto-fill base amount from fee type default
            $('select[name="fee_type_id"]').on('change', function() {
                var amount = $(this).find('option:selected').data('amount');
                if (amount !== undefined && amount !== '') {
                    $('#fee_amount').val(parseFloat(amount).toFixed(2));
                    calcTotal();
                }
            });

            var APP_URL = '{{ url('/') }}';
            $('#class_id').on('change', function() {
                var classId = $(this).val();
                var $section = $('#section_id');
                $section.empty().append('<option value="">Section</option>');
                if (classId) {
                    $.get(APP_URL + '/get-sections/' + classId, function(data) {
                        $.each(data, function(index, sec) {
                            $section.append('<option value="' + sec.id + '">' + sec.name +
                                '</option>');
                        });
                    });
                }
            });
        });
    </script>
@endpush

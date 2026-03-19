@extends('layouts.app')
@section('title', 'Invoice #INV-' . str_pad($invoice->id, 5, '0', STR_PAD_LEFT))

@section('content')
<style>
    /* Payment progress bar */
    .payment-progress-wrap { background: #e2e8f0; border-radius: 8px; height: 12px; overflow: hidden; }
    .payment-progress-bar  { height: 100%; border-radius: 8px; transition: width 0.5s; }
    /* Payment history row */
    .payment-row { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--color-border); }
    .payment-row:last-child { border-bottom: none; }
    .payment-icon { width: 36px; height: 36px; border-radius: 50%; background: rgba(16,185,129,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    /* Status badge colors */
    .badge-partial { background: rgba(245,158,11,0.15) !important; color: #d97706 !important; }
    .badge-paid    { background: rgba(16,185,129,0.15) !important; color: #059669 !important; }
    .badge-unpaid  { background: rgba(239,68,68,0.15) !important; color: #dc2626 !important; }
</style>

{{-- Header --}}
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0">Invoice #INV-{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</h1>
        <p class="mb-0 text-muted small mt-1">{{ $invoice->created_at->format('l, M d, Y') }}</p>
    </div>
    <div class="d-flex" style="gap:8px;">
        <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i>All Invoices
        </a>
        <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-pen mr-1"></i>Edit
        </a>
        <a href="{{ route('invoices.pdf', $invoice) }}" target="_blank" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-print mr-1"></i>PDF
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger mb-4">
        <i class="fas fa-exclamation-circle mr-2"></i>{{ $errors->first() }}
    </div>
@endif

@php
    $invoice->load('payments');
    $paidAmount  = $invoice->paid_amount;
    $remaining   = $invoice->remaining;
    $progress    = $invoice->progress;
    $statusColor = ['paid'=>'#10b981','partial'=>'#f59e0b','unpaid'=>'#ef4444'][$invoice->payment_status] ?? '#64748b';
    $barColor    = $statusColor;
@endphp

<div class="row">
    {{-- ── Left: Invoice Document ── --}}
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-body p-4 p-md-5">

                {{-- Invoice header --}}
                <div class="row mb-5 pb-4" style="border-bottom:2px solid var(--color-primary);">
                    <div class="col-sm-6">
                        <h2 class="font-weight-800 mb-1" style="color:var(--color-primary); font-weight:800;">AIDoctor Clinic</h2>
                        <p class="text-muted mb-0 small">123 Medical Center Blvd<br>Health City, ST 12345</p>
                    </div>
                    <div class="col-sm-6 text-sm-right mt-3 mt-sm-0">
                        <h1 style="font-weight:900; letter-spacing:3px; color:#e2e8f0; font-size:2rem;">INVOICE</h1>
                        <p class="mb-1 font-weight-bold">#INV-{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</p>
                        <p class="mb-2 text-muted small">Issued: {{ $invoice->created_at->format('M d, Y') }}</p>
                        <span class="badge badge-{{ $invoice->payment_status }} px-3 py-2" style="font-size:0.85rem; background:{{ $statusColor }}20; color:{{ $statusColor }}; border:1px solid {{ $statusColor }}40;">
                            <i class="fas fa-{{ $invoice->payment_status==='paid' ? 'check-circle' : ($invoice->payment_status==='partial' ? 'adjust' : 'clock') }} mr-1"></i>
                            {{ strtoupper($invoice->payment_status) }}
                        </span>
                    </div>
                </div>

                {{-- Bill to --}}
                <div class="row mb-5">
                    <div class="col-sm-6">
                        <div class="small font-weight-700 text-uppercase mb-1" style="color:var(--color-muted); letter-spacing:0.8px; font-weight:700;">Bill To</div>
                        <h5 class="font-weight-bold mb-1">{{ $invoice->patient->first_name }} {{ $invoice->patient->last_name }}</h5>
                        <div class="small text-muted">Patient ID: #{{ $invoice->patient_id }}</div>
                        <div class="small text-muted">{{ $invoice->patient->phone }}</div>
                    </div>
                    @if($invoice->consultation)
                    <div class="col-sm-6 text-sm-right mt-3 mt-sm-0">
                        <div class="small font-weight-700 text-uppercase mb-1" style="color:var(--color-muted); letter-spacing:0.8px; font-weight:700;">Consultation Ref</div>
                        <div class="font-weight-bold">{{ $invoice->consultation->date->format('M d, Y') }}</div>
                        <a href="{{ route('consultations.show', $invoice->consultation_id) }}" class="btn btn-sm btn-secondary mt-2" style="font-size:0.75rem;">
                            <i class="fas fa-stethoscope mr-1"></i>View Consultation
                        </a>
                    </div>
                    @endif
                </div>

                {{-- Line item --}}
                <div class="table-responsive mb-5">
                    <table class="table mb-0" style="border-radius:10px; overflow:hidden;">
                        <thead style="background:var(--color-primary); color:#fff;">
                            <tr>
                                <th class="py-3">Description</th>
                                <th class="text-right py-3" style="width:150px;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-3">
                                    <strong>Medical Consultation &amp; Services</strong><br>
                                    <span class="small text-muted">Standard clinic encounter fees including applicable diagnostic reviews.</span>
                                </td>
                                <td class="text-right py-3 align-middle">
                                    <h5 class="mb-0">{{ number_format($invoice->amount, 2) }} MAD</h5>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Totals --}}
                <div class="row justify-content-end mb-0">
                    <div class="col-sm-6 col-md-5">
                        <table class="table table-sm table-borderless mb-0" style="font-size:0.88rem;">
                            <tr>
                                <td class="text-right text-muted">Total Amount:</td>
                                <td class="text-right font-weight-bold">{{ number_format($invoice->amount, 2) }} MAD</td>
                            </tr>
                            <tr>
                                <td class="text-right text-muted">Amount Paid:</td>
                                <td class="text-right font-weight-bold" style="color:#10b981;">{{ number_format($paidAmount, 2) }} MAD</td>
                            </tr>
                            <tr style="border-top: 2px solid var(--color-primary);">
                                <td class="text-right font-weight-bold text-primary pt-2"><h5 class="mb-0">Remaining:</h5></td>
                                <td class="text-right font-weight-bold text-primary pt-2"><h5 class="mb-0">{{ number_format($remaining, 2) }} MAD</h5></td>
                            </tr>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ── Right: Payment Panel ── --}}
    <div class="col-lg-4 mb-4">

        {{-- Payment Progress Card --}}
        <div class="card shadow mb-4">
            <div class="card-body">
                <h6 class="font-weight-bold mb-3" style="font-size:0.82rem; text-transform:uppercase; letter-spacing:0.6px; color:var(--color-muted);">Payment Progress</h6>

                {{-- Big numbers --}}
                <div class="d-flex justify-content-between align-items-baseline mb-2">
                    <div>
                        <div style="font-size:1.7rem; font-weight:800; line-height:1; color:{{ $statusColor }};">{{ $progress }}%</div>
                        <div style="font-size:0.72rem; color:var(--color-muted);">of {{ number_format($invoice->amount, 2) }} MAD</div>
                    </div>
                    <div class="text-right">
                        <div class="font-weight-bold" style="color:#10b981; font-size:0.92rem;">{{ number_format($paidAmount, 2) }} MAD</div>
                        <div style="font-size:0.72rem; color:var(--color-muted);">paid</div>
                    </div>
                </div>

                {{-- Progress bar --}}
                <div class="payment-progress-wrap mb-2">
                    <div class="payment-progress-bar" style="width:{{ $progress }}%; background:{{ $barColor }};"></div>
                </div>
                @if($remaining > 0)
                    <div style="font-size:0.77rem; color:var(--color-muted);">
                        <i class="fas fa-exclamation-circle mr-1" style="color:{{ $statusColor }};"></i>
                        <strong>{{ number_format($remaining, 2) }} MAD</strong> remaining balance
                    </div>
                @else
                    <div style="font-size:0.77rem; color:#10b981;">
                        <i class="fas fa-check-circle mr-1"></i>Fully paid — no balance due
                    </div>
                @endif
            </div>
        </div>

        {{-- Add Payment Form --}}
        @if($remaining > 0)
        <div class="card shadow mb-4">
            <div class="card-header" style="padding:0.75rem 1.25rem;">
                <span class="font-weight-bold" style="font-size:0.85rem;"><i class="fas fa-plus mr-2 text-primary"></i>Record Payment</span>
            </div>
            <div class="card-body">
                <form action="{{ route('payments.store', $invoice) }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="small font-weight-700" style="color:var(--color-muted);">Amount (MAD) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light">MAD</span>
                            </div>
                            <input type="number" name="amount" class="form-control"
                                   step="0.01" min="0.01" max="{{ number_format($remaining, 2, '.', '') }}"
                                   placeholder="0.00"
                                   value="{{ old('amount', number_format($remaining, 2, '.', '')) }}" required>
                        </div>
                        <div class="small text-muted mt-1">Max: {{ number_format($remaining, 2) }} MAD</div>
                    </div>
                    <div class="form-group mb-3">
                        <label class="small font-weight-700" style="color:var(--color-muted);">Payment Method <span class="text-danger">*</span></label>
                        <select name="payment_method" class="custom-select" required>
                            <option value="">Select...</option>
                            <option value="Cash" {{ old('payment_method')=='Cash'?'selected':'' }}>💵 Cash</option>
                            <option value="Credit Card" {{ old('payment_method')=='Credit Card'?'selected':'' }}>💳 Credit Card</option>
                            <option value="Bank Transfer" {{ old('payment_method')=='Bank Transfer'?'selected':'' }}>🏦 Bank Transfer</option>
                            <option value="Insurance" {{ old('payment_method')=='Insurance'?'selected':'' }}>🏥 Insurance</option>
                            <option value="Check" {{ old('payment_method')=='Check'?'selected':'' }}>📝 Check</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="small font-weight-700" style="color:var(--color-muted);">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control"
                               value="{{ old('payment_date', now()->format('Y-m-d')) }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label class="small font-weight-700" style="color:var(--color-muted);">Notes (optional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="e.g. 2nd installment…">{{ old('notes') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-block font-weight-700">
                        <i class="fas fa-cash-register mr-1"></i>Record Payment
                    </button>
                </form>
            </div>
        </div>
        @else
        <div class="card shadow mb-4">
            <div class="card-body text-center py-4">
                <div style="width:50px;height:50px;border-radius:50%;background:rgba(16,185,129,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
                    <i class="fas fa-check-circle" style="font-size:1.5rem;color:#10b981;"></i>
                </div>
                <div class="font-weight-bold" style="color:#10b981;">Fully Settled</div>
                <div class="small text-muted mt-1">This invoice has been fully paid.</div>
            </div>
        </div>
        @endif

        {{-- Payment History --}}
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center" style="padding:0.75rem 1.25rem;">
                <span class="font-weight-bold" style="font-size:0.85rem;"><i class="fas fa-history mr-2 text-primary"></i>Payment History</span>
                <span class="badge badge-primary" style="font-size:0.65rem;">{{ $invoice->payments->count() }} payment(s)</span>
            </div>
            <div class="card-body" style="padding:0.75rem 1.25rem !important;">
                @if($invoice->payments->isEmpty())
                    <div class="text-center py-3" style="color:var(--color-muted); font-size:0.83rem;">
                        <i class="fas fa-inbox d-block mb-2" style="font-size:1.5rem; opacity:0.3;"></i>
                        No payments recorded yet.
                    </div>
                @else
                    @foreach($invoice->payments as $payment)
                    <div class="payment-row">
                        <div class="payment-icon">
                            <i class="fas fa-coins" style="color:#10b981; font-size:0.85rem;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold" style="font-size:0.85rem;">{{ number_format($payment->amount, 2) }} MAD</div>
                            <div style="font-size:0.73rem; color:var(--color-muted);">
                                {{ $payment->payment_method ?? 'Cash' }}
                                &middot; {{ $payment->payment_date->format('M d, Y') }}
                            </div>
                            @if($payment->notes)
                                <div style="font-size:0.72rem; color:var(--color-muted); font-style:italic; margin-top:2px;">{{ $payment->notes }}</div>
                            @endif
                        </div>
                        <form action="{{ route('payments.destroy', [$invoice, $payment]) }}" method="POST"
                              onsubmit="return confirm('Remove this payment entry?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="background:none; color:#ef4444; padding:4px 6px;" title="Delete">
                                <i class="fas fa-trash-alt" style="font-size:0.8rem;"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach

                    {{-- Summary bar --}}
                    <div class="pt-2 mt-1" style="border-top:1px dashed var(--color-border); font-size:0.8rem;">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Collected</span>
                            <strong style="color:#10b981;">{{ number_format($paidAmount, 2) }} MAD</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Outstanding</span>
                            <strong style="color:{{ $remaining > 0 ? '#ef4444' : '#10b981' }}">{{ number_format($remaining, 2) }} MAD</strong>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Invoices & Billing')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Financial Records</h1>
    <a href="{{ route('invoices.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Create Invoice
    </a>
</div>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">All Invoices</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Invoice ID</th>
                        <th>Date</th>
                        <th>Patient</th>
                        <th>Consultation Ref</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td class="align-middle text-dark font-weight-bold">
                                INV-{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="align-middle">
                                {{ $invoice->created_at->format('M d, Y') }}
                            </td>
                            <td class="align-middle">
                                <a href="{{ route('patients.show', $invoice->patient_id) }}" class="font-weight-bold text-primary">
                                    {{ $invoice->patient->first_name }} {{ $invoice->patient->last_name }}
                                </a>
                            </td>
                            <td class="align-middle">
                                @if($invoice->consultation_id)
                                    <a href="{{ route('consultations.show', $invoice->consultation_id) }}" class="badge badge-info px-2 py-1">View Visit</a>
                                @else
                                    <span class="text-muted small">N/A</span>
                                @endif
                            </td>
                            <td class="align-middle font-weight-bold text-gray-800">
                                ${{ number_format($invoice->amount, 2) }}
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-{{ $invoice->payment_status === 'paid' ? 'success' : 'danger' }} px-2 py-1">
                                    {{ ucfirst($invoice->payment_status) }}
                                </span>
                            </td>
                            <td class="align-middle">
                                <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-info btn-circle btn-sm shadow-sm" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning btn-circle btn-sm shadow-sm" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-file-invoice-dollar fa-3x mb-3 d-block text-gray-300"></i>
                                No invoices generated yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
             {{ $invoices->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

@endsection

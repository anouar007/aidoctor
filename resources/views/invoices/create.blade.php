@extends('layouts.app')

@section('title', 'Create Invoice')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Generate New Invoice</h1>
    <a href="{{ route('invoices.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Invoices
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Invoice Details</h6>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <form action="{{ route('invoices.store') }}" method="POST">
                    @csrf
                    
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Patient <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select name="patient_id" class="form-control" required {{ $consultation ? 'readonly style=pointer-events:none;background-color:#eaecf4;' : '' }}>
                                @if(!$consultation)
                                    <option value="">Select a patient...</option>
                                @endif
                                @foreach($patients as $p)
                                    <option value="{{ $p->id }}" {{ (old('patient_id') == $p->id || ($consultation && $consultation->patient_id == $p->id)) ? 'selected' : '' }}>
                                        {{ $p->first_name }} {{ $p->last_name }} (CIN: {{ $p->cin }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if($consultation)
                        <input type="hidden" name="consultation_id" value="{{ $consultation->id }}">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Linked Consultation</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control bg-light" value="{{ $consultation->date->format('l, F j, Y') }}" readonly>
                            </div>
                        </div>
                    @endif

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Amount ($) <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ old('amount', 50.00) }}" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Payment Status <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select name="payment_status" class="form-control" required>
                                <option value="unpaid" {{ old('payment_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid" {{ old('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Payment Method</label>
                        <div class="col-sm-9">
                            <select name="payment_method" class="form-control">
                                <option value="" {{ old('payment_method') == '' ? 'selected' : '' }}>N/A (If unpaid)</option>
                                <option value="Cash" {{ old('payment_method') == 'Cash' ? 'selected' : '' }}>Cash</option>
                                <option value="Credit Card" {{ old('payment_method') == 'Credit Card' ? 'selected' : '' }}>Credit Card</option>
                                <option value="Insurance" {{ old('payment_method') == 'Insurance' ? 'selected' : '' }}>Insurance</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0 mt-4">
                        <div class="col-sm-9 offset-sm-3 text-right">
                            <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm">
                                <i class="fas fa-file-invoice mr-1"></i> Generate Invoice
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

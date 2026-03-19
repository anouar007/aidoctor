@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Invoice #INV-{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</h1>
    <a href="{{ route('invoices.show', $invoice) }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-times fa-sm text-white-50"></i> Cancel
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

                <form action="{{ route('invoices.update', $invoice) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Patient</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control bg-light" value="{{ $invoice->patient->first_name }} {{ $invoice->patient->last_name }}" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Amount ($) <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="number" step="0.01" min="0" name="amount" class="form-control" value="{{ old('amount', $invoice->amount) }}" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Payment Status <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select name="payment_status" class="form-control" required>
                                <option value="unpaid" {{ old('payment_status', $invoice->payment_status) == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid" {{ old('payment_status', $invoice->payment_status) == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Payment Method</label>
                        <div class="col-sm-9">
                            <select name="payment_method" class="form-control">
                                <option value="" {{ old('payment_method', $invoice->payment_method) == '' ? 'selected' : '' }}>N/A</option>
                                <option value="Cash" {{ old('payment_method', $invoice->payment_method) == 'Cash' ? 'selected' : '' }}>Cash</option>
                                <option value="Credit Card" {{ old('payment_method', $invoice->payment_method) == 'Credit Card' ? 'selected' : '' }}>Credit Card</option>
                                <option value="Insurance" {{ old('payment_method', $invoice->payment_method) == 'Insurance' ? 'selected' : '' }}>Insurance</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row mb-0 mt-5 pt-3 border-top">
                        <div class="col-sm-12 d-flex justify-content-between">
                            <div class="d-inline-block">
                                <!-- Notice the form wrap correctly doesn't break here because HTML form nesting is illegal. So wait, we can't nest forms! -->
                                <!-- We need to use javascript or separate form for delete. -->
                                <button type="button" class="btn btn-outline-danger px-4 py-2" onclick="event.preventDefault(); if(confirm('Are you sure you want to delete this invoice?')) document.getElementById('delete-form').submit();">
                                    <i class="fas fa-trash mr-1"></i> Delete
                                </button>
                            </div>
                            <button type="submit" class="btn btn-warning px-4 py-2 shadow-sm">
                                <i class="fas fa-save mr-1"></i> Update Invoice
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Hidden delete form -->
                <form id="delete-form" action="{{ route('invoices.destroy', $invoice) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

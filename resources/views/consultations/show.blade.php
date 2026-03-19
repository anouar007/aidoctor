@extends('layouts.app')

@section('title', 'Consultation Details')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Consultation Details</h1>
    <a href="{{ route('patients.show', $consultation->patient_id) }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Patient
    </a>
</div>

<div class="row">
    <!-- Primary Details -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <div>
                    <h6 class="m-0 font-weight-bold text-primary">Encounter Details</h6>
                    <small class="text-muted">
                        {{ $consultation->date->format('l, F j, Y - h:i A') }} &bull; Dr. {{ $consultation->doctor->name }}
                    </small>
                </div>
                <a href="{{ route('consultations.edit', $consultation) }}" class="btn btn-sm btn-warning shadow-sm">
                    <i class="fas fa-pen fa-sm text-white-50"></i> Edit
                </a>
            </div>
            
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="font-weight-bold text-primary mb-2"><i class="fas fa-comment-medical mr-1"></i> Symptoms / Reason</h6>
                    <div class="p-3 bg-light border-left-primary rounded">
                        {!! nl2br(e($consultation->symptoms)) !!}
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="font-weight-bold text-warning mb-2"><i class="fas fa-stethoscope mr-1"></i> Clinical Diagnosis</h6>
                    <div class="p-3 bg-light border-left-warning rounded">
                        {!! nl2br(e($consultation->diagnosis ?: 'No diagnosis recorded.')) !!}
                    </div>
                </div>

                @if($consultation->treatments_performed)
                <div class="mb-4">
                    <h6 class="font-weight-bold text-info mb-2"><i class="fas fa-syringe mr-1"></i> Treatments Performed</h6>
                    <div class="p-3 bg-light border-left-info rounded">
                        {!! nl2br(e($consultation->treatments_performed)) !!}
                    </div>
                </div>
                @endif

                @if($consultation->notes)
                <div class="mb-4">
                    <h6 class="font-weight-bold text-dark mb-2"><i class="fas fa-file-medical-alt mr-1"></i> Private Notes</h6>
                    <div class="p-3 border-left-dark rounded" style="background-color: #fffde7;">
                        {!! nl2br(e($consultation->notes)) !!}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Related Documents/Entities -->
    <div class="col-xl-4 col-lg-5">
        
        <!-- Prescriptions Widget -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-pills mr-1"></i> Prescriptions</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('prescriptions.store') }}" method="POST" class="mb-3 pb-3 border-bottom">
                    @csrf
                    <input type="hidden" name="consultation_id" value="{{ $consultation->id }}">
                    
                    <div class="form-row">
                        <div class="form-group col-md-6 mb-2">
                            <input type="text" name="medicine_name" class="form-control form-control-sm" placeholder="Medicine Name" required>
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <input type="text" name="dosage" class="form-control form-control-sm" placeholder="Dosage (e.g. 500mg)" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6 mb-2">
                            <input type="text" name="duration" class="form-control form-control-sm" placeholder="Duration (e.g. 5 days)" required>
                        </div>
                        <div class="form-group col-md-6 mb-2">
                            <input type="text" name="instructions" class="form-control form-control-sm" placeholder="Instructions">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fas fa-plus fa-sm"></i> Add Medicine</button>
                </form>

                @if($consultation->prescriptions->count() > 0)
                    <ul class="list-group list-group-flush small">
                        @foreach($consultation->prescriptions as $rx)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <strong class="text-gray-800">{{ $rx->medicine_name }}</strong><br>
                                    <span class="text-muted">{{ $rx->dosage }} | {{ $rx->duration }}</span>
                                </div>
                                <form action="{{ route('prescriptions.destroy', $rx) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this medicine?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-circle btn-sm" title="Remove">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                    <div class="text-center mt-3">
                        <a href="{{ route('prescriptions.pdf', $consultation) }}" target="_blank" class="btn btn-sm btn-outline-secondary w-100">
                            <i class="fas fa-print mr-1"></i> Print Prescription
                        </a>
                    </div>
                @else
                    <p class="text-muted small text-center mb-0">No prescriptions issued.</p>
                @endif
            </div>
        </div>

        <!-- Tests Widget -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-vial mr-1"></i> Lab Tests</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('tests.store') }}" method="POST" enctype="multipart/form-data" class="mb-3 pb-3 border-bottom">
                    @csrf
                    <input type="hidden" name="consultation_id" value="{{ $consultation->id }}">
                    <div class="form-group mb-2">
                        <input type="text" name="test_name" class="form-control form-control-sm" placeholder="Test Name (e.g. Blood Test CBC)" required>
                    </div>
                    <div class="form-group mb-2">
                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="Optional notes for lab tech">
                    </div>
                    <div class="form-group mb-2">
                        <label class="small text-muted mb-1 d-block">Upload Result (Optional)</label>
                        <input type="file" name="result_file" class="form-control-file form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fas fa-plus fa-sm"></i> Request Test</button>
                </form>

                @if($consultation->tests->count() > 0)
                    <ul class="list-group list-group-flush small">
                        @foreach($consultation->tests as $test)
                            <li class="list-group-item px-0 pt-2 pb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="text-gray-800">{{ $test->test_name }}</strong>
                                    <span class="badge badge-{{ $test->status === 'completed' ? 'success' : 'warning' }} px-2 py-1">{{ ucfirst($test->status) }}</span>
                                </div>
                                
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    @if($test->result_file)
                                        <a href="{{ asset('storage/' . $test->result_file) }}" target="_blank" class="btn btn-sm btn-info py-0 px-2">
                                            <i class="fas fa-file-alt fa-sm"></i> View Result
                                        </a>
                                    @else
                                        <form action="{{ route('tests.update', $test) }}" method="POST" enctype="multipart/form-data" class="d-inline-flex">
                                            @csrf
                                            @method('PUT')
                                            <input type="file" name="result_file" class="d-none" id="upload-{{ $test->id }}" required onchange="this.form.submit()">
                                            <label for="upload-{{ $test->id }}" class="btn btn-sm btn-success py-0 px-2 mb-0 cursor-pointer">
                                                <i class="fas fa-upload fa-sm"></i> Upload
                                            </label>
                                        </form>
                                    @endif
                                    
                                    <form action="{{ route('tests.destroy', $test) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this test request?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2 border-0">
                                            <i class="fas fa-trash fa-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted small text-center mb-0">No lab tests requested.</p>
                @endif
            </div>
        </div>

        <!-- Billing/Invoice Widget -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-file-invoice-dollar mr-1"></i> Billing</h6>
            </div>
            <div class="card-body py-3">
                @if($consultation->invoice)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-weight-bold text-gray-800">Amount:</span> 
                        <span class="text-success font-weight-bold">${{ number_format($consultation->invoice->amount, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold text-gray-800">Status:</span> 
                        <span class="badge badge-{{ $consultation->invoice->payment_status === 'paid' ? 'success' : ($consultation->invoice->payment_status === 'unpaid' ? 'danger' : 'warning') }} px-2 py-1">
                            {{ ucfirst($consultation->invoice->payment_status) }}
                        </span>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('invoices.show', $consultation->invoice) }}" class="btn btn-sm btn-outline-success btn-block">
                            View Invoice
                        </a>
                    </div>
                @else
                    <p class="text-muted small text-center mb-3">No invoice generated for this visit.</p>
                    <a href="{{ route('invoices.create', ['consultation_id' => $consultation->id]) }}" class="btn btn-sm btn-success btn-block">
                        <i class="fas fa-file-invoice mr-1"></i> Generate Invoice
                    </a>
                @endif
            </div>
        </div>

    </div>
</div>

@endsection

@extends('layouts.app')

@section('title', 'Start Consultation')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">New Consultation</h1>
    <a href="{{ route('patients.show', $patient->id) }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Patient
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Consultation for {{ $patient->first_name }} {{ $patient->last_name }}</h6>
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

                <form action="{{ route('consultations.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                    
                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Symptoms & Reason for Visit <span class="text-danger">*</span></label>
                        <textarea name="symptoms" class="form-control" rows="4" required placeholder="Describe the patient's symptoms or complaint...">{{ old('symptoms') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Clinical Diagnosis</label>
                        <textarea name="diagnosis" class="form-control" rows="3" placeholder="Enter clinical diagnosis...">{{ old('diagnosis') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Treatments Performed</label>
                        <textarea name="treatments_performed" class="form-control" rows="3" placeholder="Any treatments done during the visit?">{{ old('treatments_performed') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Consultation Notes (Private)</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Internal doctor notes...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="form-group w-50">
                        <label class="font-weight-bold text-gray-800">Next Recommended Visit</label>
                        <input type="date" name="next_visit_date" class="form-control" value="{{ old('next_visit_date') }}">
                    </div>

                    <div class="form-group text-right mt-4 mb-0">
                        <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm">
                            <i class="fas fa-save mr-1"></i> Save & Continue to Prescriptions
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

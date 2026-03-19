@extends('layouts.app')

@section('title', 'Edit Consultation')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Consultation #{{ $consultation->id }}</h1>
    <a href="{{ route('consultations.show', $consultation) }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-times fa-sm text-white-50"></i> Cancel
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Consultation Records Update</h6>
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

                <form action="{{ route('consultations.update', $consultation) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Symptoms & Reason for Visit <span class="text-danger">*</span></label>
                        <textarea name="symptoms" class="form-control" rows="4" required>{{ old('symptoms', $consultation->symptoms) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Clinical Diagnosis</label>
                        <textarea name="diagnosis" class="form-control" rows="3">{{ old('diagnosis', $consultation->diagnosis) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Treatments Performed</label>
                        <textarea name="treatments_performed" class="form-control" rows="3">{{ old('treatments_performed', $consultation->treatments_performed) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Consultation Notes (Private)</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $consultation->notes) }}</textarea>
                    </div>

                    <div class="form-group w-50">
                        <label class="font-weight-bold text-gray-800">Next Recommended Visit</label>
                        <input type="date" name="next_visit_date" class="form-control" value="{{ old('next_visit_date', optional($consultation->next_visit_date)->format('Y-m-d')) }}">
                    </div>

                    <div class="form-group text-right mt-4 mb-0">
                        <button type="submit" class="btn btn-warning px-4 py-2 shadow-sm">
                            <i class="fas fa-save mr-1"></i> Update Consultation
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

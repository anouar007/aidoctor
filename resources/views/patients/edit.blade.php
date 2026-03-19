@extends('layouts.app')

@section('title', 'Edit Patient: ' . $patient->first_name)

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Patient</h1>
    <a href="{{ route('patients.show', $patient) }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Profile
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-9 col-lg-10">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Patient Details</h6>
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

                <form action="{{ route('patients.update', $patient) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <h5 class="font-weight-bold text-dark mb-3">Personal Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-800">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $patient->first_name) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-800">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $patient->last_name) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-800">Phone <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $patient->phone) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-800">CIN / ID Number <span class="text-danger">*</span></label>
                                <input type="text" name="cin" class="form-control" value="{{ old('cin', $patient->cin) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-800">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $patient->date_of_birth) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-800">Gender <span class="text-danger">*</span></label>
                                <select name="gender" class="form-control" required>
                                    <option value="Male" {{ old('gender', $patient->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $patient->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Address</label>
                        <textarea name="address" class="form-control" rows="2">{{ old('address', $patient->address) }}</textarea>
                    </div>

                    <hr class="my-4">
                    <h5 class="font-weight-bold text-dark mb-3">Medical Profile</h5>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Allergies</label>
                        <textarea name="allergies" class="form-control" rows="2">{{ old('allergies', $patient->allergies) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Chronic Diseases</label>
                        <textarea name="chronic_diseases" class="form-control" rows="2">{{ old('chronic_diseases', $patient->chronic_diseases) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-gray-800">Additional Notes</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $patient->notes) }}</textarea>
                    </div>

                    <div class="form-group text-right mt-4 mb-0">
                        <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                            <i class="fas fa-save mr-1"></i> Update Details
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

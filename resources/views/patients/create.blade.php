@extends('layouts.app')

@section('title', 'Add New Patient')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Add New Patient</h1>
    <a href="{{ route('patients.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Directory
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

                <form action="{{ route('patients.store') }}" method="POST">
                    @csrf
                    
                    <h5 class="font-weight-bold text-dark mb-3">Personal Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="first_name" class="font-weight-bold text-gray-800">First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_name" class="font-weight-bold text-gray-800">Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone" class="font-weight-bold text-gray-800">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cin" class="font-weight-bold text-gray-800">CIN / ID Number <span class="text-danger">*</span></label>
                                <input type="text" name="cin" id="cin" class="form-control" value="{{ old('cin') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date_of_birth" class="font-weight-bold text-gray-800">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="gender" class="font-weight-bold text-gray-800">Gender <span class="text-danger">*</span></label>
                                <select name="gender" id="gender" class="form-control" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address" class="font-weight-bold text-gray-800">Address</label>
                        <textarea name="address" id="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                    </div>

                    <hr class="my-4">
                    <h5 class="font-weight-bold text-dark mb-3">Medical Profile</h5>

                    <div class="form-group">
                        <label for="allergies" class="font-weight-bold text-gray-800">Allergies</label>
                        <textarea name="allergies" id="allergies" class="form-control" rows="2" placeholder="List any known allergies...">{{ old('allergies') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="chronic_diseases" class="font-weight-bold text-gray-800">Chronic Diseases</label>
                        <textarea name="chronic_diseases" id="chronic_diseases" class="form-control" rows="2" placeholder="List chronic conditions if any...">{{ old('chronic_diseases') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="notes" class="font-weight-bold text-gray-800">Additional Notes</label>
                        <textarea name="notes" id="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>

                    <div class="form-group text-right mt-4 mb-0">
                        <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm">
                            <i class="fas fa-save mr-1"></i> Save Patient
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

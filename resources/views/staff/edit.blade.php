@extends('layouts.app')

@section('title', 'Edit Staff Member')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Account: {{ $staff->name }}</h1>
    <a href="{{ route('staff.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-times fa-sm text-white-50"></i> Cancel
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Account Details</h6>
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

                <form action="{{ route('staff.update', $staff) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Full Name <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="name" class="form-control" value="{{ old('name', $staff->name) }}" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Email Address <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="email" name="email" class="form-control" value="{{ old('email', $staff->email) }}" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">System Role <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <select name="role" class="form-control" required {{ $staff->id === auth()->id() ? 'disabled' : '' }}>
                                <option value="doctor" {{ $staff->role === 'doctor' ? 'selected' : '' }}>Doctor</option>
                                <option value="nurse" {{ $staff->role === 'nurse' ? 'selected' : '' }}>Nurse</option>
                                <option value="receptionist" {{ $staff->role === 'receptionist' ? 'selected' : '' }}>Receptionist</option>
                                <option value="assistant" {{ $staff->role === 'assistant' ? 'selected' : '' }}>Medical Assistant</option>
                                <option value="admin" {{ $staff->role === 'admin' ? 'selected' : '' }}>System Administrator</option>
                            </select>
                            @if($staff->id === auth()->id())
                                <input type="hidden" name="role" value="{{ $staff->role }}">
                                <small class="form-text text-warning mt-2"><i class="fas fa-exclamation-triangle mr-1"></i> You cannot change your own role.</small>
                            @endif
                        </div>
                    </div>

                    <hr class="mt-5 mb-4 border-top border-primary">
                    <h6 class="font-weight-bold text-primary mb-3">Change Password (Optional)</h6>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">New Password</label>
                        <div class="col-sm-9">
                            <input type="password" name="password" class="form-control" minlength="8" placeholder="Leave blank to keep current">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Confirm Password</label>
                        <div class="col-sm-9">
                            <input type="password" name="password_confirmation" class="form-control" minlength="8">
                        </div>
                    </div>

                    <div class="form-group row mb-0 mt-5 pt-3 border-top">
                        <div class="col-sm-9 offset-sm-3 text-right">
                            <button type="submit" class="btn btn-warning px-4 py-2 shadow-sm">
                                <i class="fas fa-save mr-1"></i> Update Account
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

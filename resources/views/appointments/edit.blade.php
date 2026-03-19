@extends('layouts.app')

@section('title', 'Edit Appointment')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Appointment</h1>
    <a href="{{ route('appointments.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-light shadow-sm text-gray-700 border">
        <i class="fas fa-arrow-left fa-sm text-gray-500 mr-1"></i> Back to Schedule
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-9">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Manage Appointment</h6>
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

                <form action="{{ route('appointments.update', $appointment) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Patient</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light text-primary"><i class="fas fa-user-circle"></i></span>
                                </div>
                                <input type="text" class="form-control" value="{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }} (ID: #{{ $appointment->patient_id }})" readonly style="background-color: #f8f9fc; pointer-events: none;">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Provider <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light text-primary"><i class="fas fa-user-md"></i></span>
                                </div>
                                <select name="user_id" class="form-control" required>
                                    @foreach($doctors as $d)
                                        <option value="{{ $d->id }}" {{ old('user_id', $appointment->user_id) == $d->id ? 'selected' : '' }}>
                                            {{ Str::startsWith($d->name, 'Dr.') ? $d->name : 'Dr. ' . $d->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Date & Time <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light text-primary"><i class="fas fa-calendar-alt"></i></span>
                                </div>
                                <input type="datetime-local" name="appointment_date" class="form-control" value="{{ old('appointment_date', \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d\TH:i')) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Status <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light text-primary"><i class="fas fa-info-circle"></i></span>
                                </div>
                                <select name="status" class="form-control" required>
                                    <option value="confirmed" {{ old('status', $appointment->status) == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="cancelled" {{ old('status', $appointment->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="completed" {{ old('status', $appointment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-gray-800">Notes</label>
                        <div class="col-sm-9">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light text-primary"><i class="fas fa-comment-dots"></i></span>
                                </div>
                                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $appointment->notes) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row mb-0 mt-4">
                        <div class="col-sm-9 offset-sm-3 text-right">
                            <hr>
                            <button type="submit" class="btn btn-warning px-4 py-2 shadow-sm rounded-pill font-weight-bold">
                                <i class="fas fa-save mr-2"></i> Update Schedule
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

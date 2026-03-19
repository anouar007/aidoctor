@extends('layouts.app')

@section('title', 'Staff Management')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Clinic Staff</h1>
    <a href="{{ route('staff.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-user-plus fa-sm text-white-50"></i> Add Staff
    </a>
</div>

<!-- DataTales Example -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Staff Directory</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staff as $member)
                        <tr>
                            <td class="align-middle">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center font-weight-bold shadow-sm mr-3" style="width: 40px; height: 40px; font-size: 1.2rem;">
                                        {{ substr($member->name, 0, 1) }}
                                    </div>
                                    <strong class="text-gray-800">{{ $member->name }}</strong>
                                </div>
                            </td>
                            <td class="align-middle text-muted">{{ $member->email }}</td>
                            <td class="align-middle">
                                @if($member->role === 'doctor')
                                    <span class="badge badge-primary px-2 py-1"><i class="fas fa-user-md mr-1"></i> Doctor</span>
                                @elseif($member->role === 'admin')
                                    <span class="badge badge-danger px-2 py-1"><i class="fas fa-user-shield mr-1"></i> Admin</span>
                                @elseif($member->role === 'nurse')
                                    <span class="badge badge-info px-2 py-1" style="background-color: #0ea5e9;"><i class="fas fa-user-nurse mr-1"></i> Nurse</span>
                                @elseif($member->role === 'receptionist')
                                    <span class="badge badge-dark px-2 py-1" style="background-color: #8b5cf6;"><i class="fas fa-headset mr-1"></i> Receptionist</span>
                                @else
                                    <span class="badge badge-info px-2 py-1"><i class="fas fa-user mr-1"></i> Assistant</span>
                                @endif
                            </td>
                            <td class="align-middle text-muted">{{ $member->created_at->format('M d, Y') }}</td>
                            <td class="align-middle">
                                <a href="{{ route('staff.show', $member) }}" class="btn btn-info btn-circle btn-sm shadow-sm" title="View Profile">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('staff.edit', $member) }}" class="btn btn-warning btn-circle btn-sm shadow-sm" title="Edit Account">
                                    <i class="fas fa-pen"></i>
                                </a>
                                @if($member->id !== auth()->id())
                                    <form action="{{ route('staff.destroy', $member) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this staff member?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-circle btn-sm shadow-sm" title="Delete Account">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

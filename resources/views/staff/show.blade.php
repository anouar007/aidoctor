@extends('layouts.app')

@section('title', 'Staff Member Profile')

@section('content')

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Staff Profile</h1>
    <div>
        <a href="{{ route('staff.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm mr-2">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Directory
        </a>
        <a href="{{ route('staff.edit', $staff) }}" class="d-none d-sm-inline-block btn btn-sm btn-warning shadow-sm">
            <i class="fas fa-pen fa-sm text-white-50"></i> Edit Profile
        </a>
    </div>
</div>

<div class="row">
    <!-- Profile Sidebar -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-body text-center pt-5 pb-4 border-bottom border-primary">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow" style="width: 120px; height: 120px; font-size: 3.5rem; font-weight: bold;">
                    {{ substr($staff->name, 0, 1) }}
                </div>
                <h4 class="font-weight-bold text-gray-800 mb-1">{{ $staff->name }}</h4>
                <p class="text-muted text-capitalize mb-2 font-weight-bold">
                    <i class="fas fa-id-badge mr-1"></i> {{ $staff->role }}
                </p>
                <div class="mt-3">
                    @if($staff->role === 'doctor')
                        <span class="badge badge-primary px-3 py-2"><i class="fas fa-user-md mr-1"></i> Doctor</span>
                    @elseif($staff->role === 'admin')
                        <span class="badge badge-danger px-3 py-2"><i class="fas fa-user-shield mr-1"></i> Admin</span>
                    @elseif($staff->role === 'nurse')
                        <span class="badge badge-info px-3 py-2" style="background-color: #0ea5e9;"><i class="fas fa-user-nurse mr-1"></i> Nurse</span>
                    @elseif($staff->role === 'receptionist')
                        <span class="badge badge-dark px-3 py-2" style="background-color: #8b5cf6;"><i class="fas fa-headset mr-1"></i> Receptionist</span>
                    @else
                        <span class="badge badge-info px-3 py-2"><i class="fas fa-user mr-1"></i> Assistant</span>
                    @endif
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="mb-4">
                    <p class="text-muted small font-weight-bold mb-1">Email Address</p>
                    <a href="mailto:{{ $staff->email }}" class="text-primary font-weight-bold">{{ $staff->email }}</a>
                </div>
                <div>
                    <p class="text-muted small font-weight-bold mb-1">Date Joined</p>
                    <p class="text-gray-800 font-weight-bold mb-0"><i class="fas fa-calendar-alt mr-2 text-gray-400"></i> {{ $staff->created_at->format('F d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-xl-8 col-lg-7">
        
        <!-- Weekly Schedule -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-clock mr-1"></i> Weekly Schedule</h6>
            </div>
            <div class="card-body p-0">
                @if($staff->staffSchedules && $staff->staffSchedules->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-borderless table-vcenter mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="pl-4">Day</th>
                                    <th>Hours</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($staff->staffSchedules as $schedule)
                                    <tr>
                                        <td class="pl-4 font-weight-bold text-gray-800">{{ $schedule->day_of_week }}</td>
                                        <td class="text-muted">
                                            @if($schedule->is_working && $schedule->start_time && $schedule->end_time)
                                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($schedule->is_working)
                                                <span class="text-success font-weight-bold small"><i class="fas fa-check-circle mr-1"></i> Scheduled</span>
                                            @else
                                                <span class="text-muted font-weight-bold small"><i class="fas fa-moon mr-1"></i> Off</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="py-5 text-center text-muted">
                        <i class="fas fa-calendar-times fa-3x mb-3 text-gray-300"></i>
                        <p class="mb-0">No schedules defined yet. Schedule module component coming soon.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Activity Logs -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-clipboard-list mr-1"></i> Recent Activity</h6>
            </div>
            <div class="card-body">
                @if($staff->activityLogs && $staff->activityLogs->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($staff->activityLogs as $log)
                            <div class="list-group-item px-0 py-3 border-bottom d-flex align-items-center justify-content-between">
                                <div>
                                    <i class="fas fa-caret-right text-success mr-2"></i>
                                    <span class="text-gray-800">{{ $log->action }}</span>
                                    @if($log->details)
                                        <span class="text-muted small d-block mt-1 pl-4">{{ $log->details }}</span>
                                    @endif
                                </div>
                                <span class="badge badge-light px-2 py-1 text-muted">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="py-4 text-center text-muted">
                        <p class="mb-0">No system activities logged yet.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

@endsection

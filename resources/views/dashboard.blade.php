@extends('layouts.app')

@section('title', 'Dashboard Overview')

@section('content')

{{-- Welcome Row --}}
<div class="row mb-2">
    <div class="col-12">
        <div style="background: linear-gradient(135deg, #0a1628 0%, #0d2247 60%, #14b8a6 100%);
                    border-radius: 20px; padding: 2rem 2.5rem; margin-bottom: 1.75rem;
                    position: relative; overflow: hidden;">
            <div style="position:absolute; top:-30px; right:-30px; width:160px; height:160px;
                        background: rgba(255,255,255,0.04); border-radius:50%;"></div>
            <div style="position:absolute; bottom:-60px; right:80px; width:200px; height:200px;
                        background: rgba(20,184,166,0.08); border-radius:50%;"></div>
            <div style="position:relative; z-index:1;">
                <h2 style="color:#fff; font-weight:800; font-size:1.6rem; margin:0 0 0.35rem; letter-spacing:-0.5px;">
                    Welcome back, {{ auth()->user()->name }} 👋
                </h2>
                <p style="color:#94a3b8; margin:0; font-size:0.9rem;">
                    Here's your clinic overview for today, {{ now()->format('l, F j, Y') }}.
                </p>
            </div>
        </div>
    </div>
</div>

@if(isset($lowStockCount) && $lowStockCount > 0)
    <div class="alert alert-danger alert-dismissible fade show mb-4 d-flex align-items-center justify-content-between" role="alert">
        <div class="d-flex align-items-center">
            <i class="fa-solid fa-triangle-exclamation fa-lg mr-3"></i>
            <div>
                <strong>Inventory Alert:</strong>
                You have {{ $lowStockCount }} item(s) running low on stock.
            </div>
        </div>
        <a href="{{ route('inventory.index') }}" class="btn btn-danger btn-sm ml-3">View Inventory</a>
        <button type="button" class="close ml-2" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

{{-- Stat Cards --}}
<div class="row mb-4">

    {{-- Total Patients --}}
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary h-100" style="padding: 0.25rem 0;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#14b8a6; margin-bottom:0.4rem;">Total Patients</div>
                        <div style="font-size:2rem; font-weight:800; color:#1e293b; line-height:1;">{{ number_format($totalPatients) }}</div>
                    </div>
                    <div style="width:52px; height:52px; background:rgba(20,184,166,0.12); border-radius:14px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-users" style="font-size:1.3rem; color:#14b8a6;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Today's Appointments --}}
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success h-100" style="padding: 0.25rem 0;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#10b981; margin-bottom:0.4rem;">Today's Appointments</div>
                        <div style="font-size:2rem; font-weight:800; color:#1e293b; line-height:1;">{{ number_format($todaysAppointments) }}</div>
                    </div>
                    <div style="width:52px; height:52px; background:rgba(16,185,129,0.12); border-radius:14px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-calendar-day" style="font-size:1.3rem; color:#10b981;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Monthly Revenue --}}
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info h-100" style="padding: 0.25rem 0;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#3b82f6; margin-bottom:0.4rem;">Monthly Revenue</div>
                        <div style="font-size:2rem; font-weight:800; color:#1e293b; line-height:1;">${{ number_format($monthlyRevenue, 0) }}</div>
                    </div>
                    <div style="width:52px; height:52px; background:rgba(59,130,246,0.12); border-radius:14px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-file-invoice-dollar" style="font-size:1.3rem; color:#3b82f6;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Consultations --}}
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning h-100" style="padding: 0.25rem 0;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#f59e0b; margin-bottom:0.4rem;">Recent Consultations</div>
                        <div style="font-size:2rem; font-weight:800; color:#1e293b; line-height:1;">{{ $recentConsultations->count() }}</div>
                    </div>
                    <div style="width:52px; height:52px; background:rgba(245,158,11,0.12); border-radius:14px; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-notes-medical" style="font-size:1.3rem; color:#f59e0b;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


{{-- ── Today's Appointment Timeline Strip ── --}}
<div class="card shadow mb-4" style="overflow:hidden;">
    <div class="card-header d-flex align-items-center justify-content-between" style="padding:0.75rem 1.25rem;">
        <div class="d-flex align-items-center" style="gap:10px;">
            <div style="width:30px;height:30px;border-radius:8px;background:rgba(20,184,166,0.12);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-stream text-primary" style="font-size:0.8rem;"></i>
            </div>
            <span style="font-weight:700; font-size:0.88rem;">Today's Appointments</span>
            @if(isset($todaysAppointmentList))
                <span class="badge badge-primary rounded-pill" style="font-size:0.68rem;">{{ $todaysAppointmentList->count() }} scheduled</span>
            @endif
        </div>
        <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-secondary" style="font-size:0.75rem; padding:4px 12px;">View All</a>
    </div>
    <div class="card-body py-3" style="padding:0.75rem 1.25rem !important;">
        @if(isset($todaysAppointmentList) && $todaysAppointmentList->count() > 0)
            <div style="display:flex; gap:10px; overflow-x:auto; padding-bottom:4px; scrollbar-width:thin;">
                @foreach($todaysAppointmentList->sortBy('appointment_date') as $appt)
                @php
                    $t = \Carbon\Carbon::parse($appt->appointment_date);
                    $isPast = $t->isPast();
                    $bgColor = $appt->status === 'completed' ? 'rgba(16,185,129,0.1)' : ($appt->status === 'cancelled' ? 'rgba(239,68,68,0.08)' : 'rgba(20,184,166,0.08)');
                    $borderColor = $appt->status === 'completed' ? '#10b981' : ($appt->status === 'cancelled' ? '#ef4444' : '#14b8a6');
                    $textColor = $appt->status === 'completed' ? '#059669' : ($appt->status === 'cancelled' ? '#dc2626' : '#0d9488');
                @endphp
                <a href="{{ route('appointments.edit', $appt) }}" class="text-decoration-none flex-shrink-0"
                   style="background:{{ $bgColor }};border:1px solid {{ $borderColor }};border-radius:10px;padding:8px 14px;min-width:150px;display:block;opacity:{{ ($isPast && $appt->status !== 'completed') ? '0.6' : '1' }};">
                    <div style="font-size:0.72rem;font-weight:800;color:{{ $textColor }};margin-bottom:3px;">
                        {{ $t->format('h:i A') }}
                    </div>
                    <div style="font-size:0.82rem;font-weight:700;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $appt->patient->first_name }} {{ $appt->patient->last_name }}
                    </div>
                    <div style="font-size:0.7rem;color:#64748b;margin-top:2px;">
                        Dr. {{ $appt->doctor->name }}
                    </div>
                </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-2" style="color:var(--color-muted); font-size:0.83rem;">
                <i class="fas fa-calendar-times mr-2 opacity-50"></i>No appointments scheduled for today.
                <a href="{{ route('appointments.create') }}" class="ml-2 text-primary font-weight-600">Schedule one →</a>
            </div>
        @endif
    </div>
</div>

{{-- ── Quick Actions Widget ── --}}
<div class="card shadow mb-4">
    <div class="card-body py-3">
        <div class="d-flex align-items-center" style="gap:10px; flex-wrap:wrap;">
            <span style="font-size:0.78rem;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:var(--color-muted);margin-right:4px;">Quick Actions:</span>
            <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="fas fa-calendar-plus mr-1"></i>Schedule Appointment
            </a>
            <a href="{{ route('patients.create') }}" class="btn btn-secondary btn-sm rounded-pill px-3">
                <i class="fas fa-user-plus mr-1"></i>Register Patient
            </a>
            <a href="{{ route('daily.index') }}" class="btn btn-secondary btn-sm rounded-pill px-3">
                <i class="fas fa-bolt mr-1"></i>Daily Briefing
            </a>
            <a href="{{ route('invoices.create') }}" class="btn btn-secondary btn-sm rounded-pill px-3">
                <i class="fas fa-file-invoice-dollar mr-1"></i>New Invoice
            </a>
        </div>
    </div>
</div>

{{-- Recent Consultations Table --}}
<div class="row">
    <div class="col-lg-12">
        <div class="card mb-4">
            <div class="card-header">
                <span class="text-primary">Recent Consultations</span>
                <a href="{{ url('/consultations') }}" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-arrow-right mr-1"></i> View All
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Diagnosis</th>
                                <th>Next Visit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentConsultations as $consultation)
                                <tr>
                                    <td style="color:#64748b; font-size:0.82rem;">
                                        <i class="fa-regular fa-clock mr-1"></i>
                                        {{ $consultation->date->format('M d, Y h:i A') }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center" style="gap:10px;">
                                            <div style="width:32px; height:32px; border-radius:50%; background:rgba(20,184,166,0.12); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                                <i class="fa-solid fa-user" style="font-size:0.75rem; color:#14b8a6;"></i>
                                            </div>
                                            <span style="font-weight:600; color:#1e293b;">{{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }}</span>
                                        </div>
                                    </td>
                                    <td style="color:#475569;">Dr. {{ $consultation->doctor->name }}</td>
                                    <td style="color:#475569;">{{ \Illuminate\Support\Str::limit($consultation->diagnosis, 30) ?: '—' }}</td>
                                    <td>
                                        @if($consultation->next_visit_date)
                                            <span class="badge badge-info">{{ $consultation->next_visit_date->format('M d, Y') }}</span>
                                        @else
                                            <span style="color:#94a3b8; font-size:0.8rem;">None</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5" style="color:#94a3b8;">
                                        <i class="fa-solid fa-inbox fa-3x d-block mb-3" style="color:#e2e8f0;"></i>
                                        No recent consultations found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

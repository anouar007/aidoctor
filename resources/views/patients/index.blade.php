@extends('layouts.app')
@section('title', 'Patients Directory')

@section('content')
<style>
    /* ── Patient Card Grid ── */
    .patient-card {
        border-radius: var(--radius-lg) !important;
        border: 1px solid var(--color-border) !important;
        transition: transform 0.18s, box-shadow 0.18s !important;
        overflow: hidden;
    }
    .patient-card:hover {
        transform: translateY(-3px) !important;
        box-shadow: 0 8px 28px rgba(0,0,0,0.10) !important;
    }
    .patient-card .avatar-wrap {
        position: relative; display: inline-block;
    }
    .patient-card .avatar {
        width: 58px; height: 58px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem; font-weight: 800; color: #fff;
    }
    .patient-card .allergy-dot {
        position: absolute; top: -2px; right: -2px;
        width: 16px; height: 16px; border-radius: 50%;
        background: #ef4444; border: 2px solid #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.55rem; color: #fff; font-weight: 700;
        cursor: help;
    }
    .patient-card .card-footer {
        background: #f8fafc !important;
        border-top: 1px solid var(--color-border) !important;
        padding: 0.6rem 1rem !important;
        display: flex; gap: 6px;
    }
    .patient-card .card-footer .btn {
        flex: 1; font-size: 0.73rem; font-weight: 600;
        padding: 5px 4px; border-radius: 8px;
    }
    .gender-badge {
        font-size: 0.65rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: 0.5px; padding: 2px 8px; border-radius: 20px;
    }
    .gender-m { background: rgba(99,102,241,0.1); color: #6366f1; }
    .gender-f { background: rgba(236,72,153,0.1); color: #ec4899; }
    .patient-search-wrap { position: relative; }
    .patient-search-wrap .fa-search {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        color: var(--color-muted); font-size: 0.85rem; pointer-events: none;
    }
    .patient-search-wrap input { padding-left: 38px !important; }
    /* Avatar color seeds */
    .av-0 { background: linear-gradient(135deg,#14b8a6,#0d9488); }
    .av-1 { background: linear-gradient(135deg,#6366f1,#4f46e5); }
    .av-2 { background: linear-gradient(135deg,#f59e0b,#d97706); }
    .av-3 { background: linear-gradient(135deg,#ec4899,#db2777); }
    .av-4 { background: linear-gradient(135deg,#3b82f6,#2563eb); }
    .av-5 { background: linear-gradient(135deg,#10b981,#059669); }
</style>

{{-- Page Header --}}
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0">Patients Directory</h1>
        <p class="mb-0 text-muted small mt-1">{{ $patients->total() }} registered patients</p>
    </div>
    <a href="{{ route('patients.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
        <i class="fas fa-user-plus mr-1"></i> Register Patient
    </a>
</div>

{{-- Search Card --}}
<div class="card shadow mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('patients.index') }}" class="d-flex align-items-center" style="gap:10px;">
            <div class="patient-search-wrap flex-grow-1">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="form-control"
                       placeholder="Search by name, phone, CIN or ID…"
                       value="{{ request('search') }}"
                       autocomplete="off">
            </div>
            <button type="submit" class="btn btn-primary px-4">Search</button>
            @if(request('search'))
                <a href="{{ route('patients.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                </a>
            @endif
        </form>
    </div>
</div>

{{-- Flash --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

{{-- Patient Cards --}}
@if($patients->isEmpty())
    <div class="text-center py-5" style="color:var(--color-muted);">
        <i class="fas fa-users-slash fa-3x mb-3 d-block" style="opacity:0.25;"></i>
        <h5>No patients found</h5>
        <p class="mb-0 small">Try a different search or register a new patient.</p>
    </div>
@else
<div class="row">
    @foreach($patients as $patient)
    @php
        $avClass = 'av-' . ($patient->id % 6);
        $hasAllergy = !empty(trim($patient->allergies ?? ''));
        $hasChronic = !empty(trim($patient->chronic_diseases ?? ''));
        $age = \Carbon\Carbon::parse($patient->date_of_birth)->age;
        $lastAppt = $patient->appointments->sortByDesc('appointment_date')->first();
        $lastVisit = $lastAppt ? \Carbon\Carbon::parse($lastAppt->appointment_date)->diffForHumans() : 'No visits yet';
        $initials = strtoupper(substr($patient->first_name,0,1) . substr($patient->last_name,0,1));
        $genderClass = strtolower($patient->gender ?? '') === 'female' ? 'gender-f' : 'gender-m';
        $genderLabel = ucfirst($patient->gender ?? 'Unknown');
    @endphp
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
        <div class="card patient-card shadow-sm h-100">
            <div class="card-body pb-2">
                <div class="d-flex align-items-start" style="gap:14px;">
                    {{-- Avatar --}}
                    <div class="avatar-wrap flex-shrink-0">
                        <div class="avatar {{ $avClass }}">{{ $initials }}</div>
                        @if($hasAllergy || $hasChronic)
                            <div class="allergy-dot" title="{{ $hasAllergy ? 'Allergies on file' : '' }}{{ ($hasAllergy && $hasChronic) ? ' · ' : '' }}{{ $hasChronic ? 'Chronic disease' : '' }}">
                                !
                            </div>
                        @endif
                    </div>
                    {{-- Info --}}
                    <div class="flex-grow-1 min-width-0">
                        <div class="font-weight-700 text-dark mb-1" style="font-size:0.92rem; font-weight:700;">
                            {{ $patient->first_name }} {{ $patient->last_name }}
                        </div>
                        <div class="d-flex align-items-center mb-1" style="gap:6px; flex-wrap:wrap;">
                            <span class="gender-badge {{ $genderClass }}">{{ $genderLabel }}</span>
                            <span style="font-size:0.76rem; color:var(--color-muted);">{{ $age }} yrs</span>
                        </div>
                        @if($patient->phone)
                            <div style="font-size:0.78rem; color:var(--color-muted);">
                                <i class="fas fa-phone mr-1"></i>{{ $patient->phone }}
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Divider --}}
                <hr style="margin:10px 0;">

                {{-- Medical flags --}}
                <div style="font-size:0.75rem; min-height:28px;">
                    @if($hasAllergy)
                        <span class="badge" style="background:rgba(239,68,68,0.1);color:#ef4444;font-size:0.65rem;padding:3px 7px;border-radius:6px;margin-right:3px;">
                            <i class="fas fa-exclamation-circle mr-1"></i>Allergies
                        </span>
                    @endif
                    @if($hasChronic)
                        <span class="badge" style="background:rgba(245,158,11,0.1);color:#f59e0b;font-size:0.65rem;padding:3px 7px;border-radius:6px;">
                            <i class="fas fa-heartbeat mr-1"></i>Chronic
                        </span>
                    @endif
                    @if(!$hasAllergy && !$hasChronic)
                        <span style="color:var(--color-muted);"><i class="fas fa-shield-alt mr-1"></i>No alerts on file</span>
                    @endif
                </div>

                {{-- Last visit --}}
                <div style="font-size:0.74rem; color:var(--color-muted); margin-top:6px;">
                    <i class="far fa-clock mr-1"></i>{{ $lastVisit }}
                </div>
            </div>

            {{-- Footer actions --}}
            <div class="card-footer">
                <a href="{{ route('patients.show', $patient) }}" class="btn btn-secondary" title="View Profile">
                    <i class="fas fa-user mr-1"></i>Profile
                </a>
                <a href="{{ route('appointments.create') }}?patient_id={{ $patient->id }}" class="btn btn-primary" title="Schedule Appointment">
                    <i class="fas fa-calendar-plus mr-1"></i>Appt
                </a>
                <a href="{{ route('consultations.create') }}?patient_id={{ $patient->id }}" class="btn btn-success" title="New Consultation" style="color:#fff;">
                    <i class="fas fa-stethoscope mr-1"></i>Consult
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
<div class="mt-2">
    {{ $patients->appends(request()->query())->links('pagination::bootstrap-4') }}
</div>
@endif

@endsection

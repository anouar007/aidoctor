@extends('layouts.app')
@section('title', 'Patient — ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<style>
    /* ── Patient Profile Styles ── */
    .profile-hero {
        background: linear-gradient(135deg, #0a1628 0%, #0d2247 55%, #14b8a6 100%);
        border-radius: var(--radius-lg);
        padding: 2rem 2.5rem;
        position: relative; overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .profile-hero::before {
        content:''; position:absolute; top:-40px; right:-40px;
        width:180px;height:180px; border-radius:50%;
        background:rgba(255,255,255,0.04);
    }
    .profile-hero .hero-avatar {
        width: 80px; height: 80px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; font-weight: 800; color: #fff;
        background: rgba(255,255,255,0.15);
        border: 3px solid rgba(255,255,255,0.3);
        flex-shrink: 0;
    }
    .profile-hero h2 { color:#fff; font-weight:800; margin:0 0 4px; font-size:1.5rem; }
    .profile-hero .hero-meta { color: rgba(255,255,255,0.65); font-size:0.85rem; }
    .hero-action-btn {
        background: rgba(255,255,255,0.12) !important;
        border: 1px solid rgba(255,255,255,0.2) !important;
        color: #fff !important;
        padding: 7px 16px !important;
        font-size: 0.78rem !important;
        font-weight: 600 !important;
        border-radius: var(--radius-sm) !important;
        transition: background 0.2s !important;
    }
    .hero-action-btn:hover {
        background: rgba(255,255,255,0.22) !important;
        color: #fff !important;
    }
    /* Medical alert banner */
    .medical-alert-banner {
        border-radius: var(--radius-md);
        border-left: 4px solid #ef4444;
        background: rgba(239,68,68,0.06);
        padding: 0.75rem 1.1rem;
        margin-bottom: 1.25rem;
        display: flex; align-items: flex-start; gap: 12px;
    }
    .medical-alert-banner .alert-icon {
        font-size: 1.1rem; color:#ef4444; margin-top:1px; flex-shrink:0;
    }
    /* Stat chips */
    .stat-chip {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-md);
        padding: 0.5rem 1rem;
        text-align: center;
        flex: 1;
    }
    .stat-chip .chip-val { font-size: 1.4rem; font-weight: 800; color: var(--color-text); line-height: 1; }
    .stat-chip .chip-lbl { font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--color-muted); margin-top: 2px; }
    /* Tabs */
    .profile-tabs .nav-link {
        font-size: 0.82rem; font-weight: 600; color: var(--color-muted);
        padding: 0.55rem 1rem;
        border: none !important; border-bottom: 2px solid transparent !important;
        border-radius: 0 !important;
        transition: color 0.15s, border-color 0.15s;
    }
    .profile-tabs .nav-link.active { color: var(--color-primary) !important; border-bottom-color: var(--color-primary) !important; }
    .profile-tabs { border-bottom: 1px solid var(--color-border); margin-bottom: 1.25rem; }
    /* Timeline */
    .timeline { position: relative; }
    .timeline::before {
        content:''; position:absolute; left:16px; top:0; bottom:0;
        width: 2px; background: var(--color-border);
    }
    .timeline-item { position: relative; padding-left: 44px; margin-bottom: 1.25rem; }
    .timeline-dot {
        position:absolute; left:0; top:4px;
        width:32px; height:32px; border-radius:50%;
        display:flex; align-items:center; justify-content:center;
        font-size:0.8rem; color:#fff; flex-shrink:0;
    }
    .timeline-item .tl-card {
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        border-radius: var(--radius-md);
        padding: 1rem 1.25rem;
        transition: box-shadow 0.15s;
    }
    .timeline-item .tl-card:hover { box-shadow: var(--shadow-md); }
    /* Info list */
    .info-row {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 0.6rem 0;
        border-bottom: 1px solid var(--color-border);
        font-size: 0.85rem;
    }
    .info-row:last-child { border-bottom: none; }
    .info-row .info-icon { width:28px; color:var(--color-muted); flex-shrink:0; text-align:center; margin-top:1px; }
    .info-row .info-label { color:var(--color-muted); font-size:0.72rem; font-weight:600; text-transform:uppercase; letter-spacing:0.4px; line-height:1.2; }
    .info-row .info-value { color:var(--color-text); font-weight:500; }
</style>

{{-- Back link --}}
<div class="mb-3">
    <a href="{{ route('patients.index') }}" class="text-muted small" style="font-weight:600; text-decoration:none;">
        <i class="fas fa-arrow-left mr-1"></i>Back to Directory
    </a>
</div>

{{-- ── Hero Banner ── --}}
@php
    $initials = strtoupper(substr($patient->first_name,0,1) . substr($patient->last_name,0,1));
    $age = \Carbon\Carbon::parse($patient->date_of_birth)->age;
    $totalVisits = $patient->consultations->count();
    $lastConsultation = $patient->consultations->sortByDesc('date')->first();
    $nextAppt = $patient->appointments->where('status','confirmed')->where('appointment_date','>=',now())->sortBy('appointment_date')->first();
    $hasAllergy = !empty(trim($patient->allergies ?? ''));
    $hasChronic = !empty(trim($patient->chronic_diseases ?? ''));
@endphp
<div class="profile-hero">
    <div class="d-flex align-items-start justify-content-between flex-wrap" style="gap:16px; position:relative; z-index:1;">
        <div class="d-flex align-items-center" style="gap:18px;">
            <div class="hero-avatar">{{ $initials }}</div>
            <div>
                <h2>{{ $patient->first_name }} {{ $patient->last_name }}</h2>
                <div class="hero-meta">
                    <span class="mr-3"><i class="far fa-id-card mr-1"></i>ID #{{ $patient->id }}</span>
                    <span class="mr-3"><i class="fas fa-birthday-cake mr-1"></i>{{ $age }} yrs · {{ ucfirst($patient->gender) }}</span>
                    @if($patient->phone)<span><i class="fas fa-phone mr-1"></i>{{ $patient->phone }}</span>@endif
                </div>
            </div>
        </div>
        <div class="d-flex flex-wrap" style="gap:8px;">
            <a href="{{ route('consultations.create') }}?patient_id={{ $patient->id }}" class="hero-action-btn btn">
                <i class="fas fa-stethoscope mr-1"></i>New Consultation
            </a>
            <a href="{{ route('appointments.create') }}?patient_id={{ $patient->id }}" class="hero-action-btn btn">
                <i class="fas fa-calendar-plus mr-1"></i>Schedule Appointment
            </a>
            <a href="{{ route('invoices.create') }}?patient_id={{ $patient->id }}" class="hero-action-btn btn">
                <i class="fas fa-file-invoice-dollar mr-1"></i>New Invoice
            </a>
            <a href="{{ route('patients.edit', $patient) }}" class="hero-action-btn btn">
                <i class="fas fa-pen mr-1"></i>Edit
            </a>
        </div>
    </div>
</div>

{{-- ── Medical Alert Banner ── --}}
@if($hasAllergy || $hasChronic)
<div class="medical-alert-banner">
    <i class="fas fa-exclamation-triangle alert-icon"></i>
    <div>
        <strong style="color:#ef4444; font-size:0.87rem;">⚠ Medical Alert</strong>
        @if($hasAllergy)
            <div style="font-size:0.82rem; margin-top:2px;"><strong>Allergies:</strong> {{ $patient->allergies }}</div>
        @endif
        @if($hasChronic)
            <div style="font-size:0.82rem; margin-top:2px;"><strong>Chronic Conditions:</strong> {{ $patient->chronic_diseases }}</div>
        @endif
    </div>
</div>
@endif

{{-- ── Stat Chips ── --}}
<div class="d-flex mb-4" style="gap:10px; flex-wrap:wrap;">
    <div class="stat-chip">
        <div class="chip-val">{{ $totalVisits }}</div>
        <div class="chip-lbl">Total Visits</div>
    </div>
    <div class="stat-chip">
        <div class="chip-val">{{ $patient->appointments->count() }}</div>
        <div class="chip-lbl">Appointments</div>
    </div>
    <div class="stat-chip">
        <div class="chip-val">{{ $patient->invoices->count() }}</div>
        <div class="chip-lbl">Invoices</div>
    </div>
    <div class="stat-chip">
        <div class="chip-val" style="font-size:0.95rem;">
            {{ $lastConsultation ? $lastConsultation->date->format('M d') : '—' }}
        </div>
        <div class="chip-lbl">Last Visit</div>
    </div>
    <div class="stat-chip">
        <div class="chip-val" style="font-size:0.95rem; color:{{ $nextAppt ? 'var(--color-primary)' : 'var(--color-muted)' }}">
            {{ $nextAppt ? \Carbon\Carbon::parse($nextAppt->appointment_date)->format('M d') : '—' }}
        </div>
        <div class="chip-lbl">Next Appt</div>
    </div>
</div>

{{-- ── Tabbed Layout ── --}}
<ul class="nav profile-tabs" id="profileTab" role="tablist">
    <li class="nav-item"><a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab"><i class="fas fa-user mr-1"></i>Overview</a></li>
    <li class="nav-item"><a class="nav-link" id="consult-tab" data-toggle="tab" href="#consultations" role="tab"><i class="fas fa-stethoscope mr-1"></i>Consultations ({{ $totalVisits }})</a></li>
    <li class="nav-item"><a class="nav-link" id="appts-tab" data-toggle="tab" href="#appointments" role="tab"><i class="fas fa-calendar-check mr-1"></i>Appointments ({{ $patient->appointments->count() }})</a></li>
    <li class="nav-item"><a class="nav-link" id="invoices-tab" data-toggle="tab" href="#invoices" role="tab"><i class="fas fa-file-invoice-dollar mr-1"></i>Billing ({{ $patient->invoices->count() }})</a></li>
</ul>

<div class="tab-content" id="profileTabContent">

    {{-- ── OVERVIEW TAB ── --}}
    <div class="tab-pane fade show active" id="overview" role="tabpanel">
        <div class="row">
            <div class="col-lg-5 mb-4">
                <div class="card shadow">
                    <div class="card-header"><span class="font-weight-bold text-primary"><i class="fas fa-address-card mr-2"></i>Personal Information</span></div>
                    <div class="card-body p-0 px-3">
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-id-card fa-sm"></i></div>
                            <div><div class="info-label">CIN</div><div class="info-value">{{ $patient->cin ?: '—' }}</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-venus-mars fa-sm"></i></div>
                            <div><div class="info-label">Gender</div><div class="info-value">{{ ucfirst($patient->gender) }}</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-birthday-cake fa-sm"></i></div>
                            <div><div class="info-label">Date of Birth</div><div class="info-value">{{ \Carbon\Carbon::parse($patient->date_of_birth)->format('M d, Y') }} · {{ $age }} years old</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-phone fa-sm"></i></div>
                            <div><div class="info-label">Phone</div><div class="info-value">{{ $patient->phone ?: '—' }}</div></div>
                        </div>
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-map-marker-alt fa-sm"></i></div>
                            <div><div class="info-label">Address</div><div class="info-value">{{ $patient->address ?: '—' }}</div></div>
                        </div>
                        @if($patient->notes)
                        <div class="info-row">
                            <div class="info-icon"><i class="fas fa-sticky-note fa-sm"></i></div>
                            <div><div class="info-label">Notes</div><div class="info-value small">{{ $patient->notes }}</div></div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-7 mb-4">
                <div class="card shadow">
                    <div class="card-header"><span class="font-weight-bold" style="color:#ef4444;"><i class="fas fa-shield-virus mr-2"></i>Medical Alerts</span></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="small font-weight-700 text-uppercase" style="color:var(--color-muted); letter-spacing:0.5px;">Allergies</label>
                            @if($hasAllergy)
                                <div class="p-2 rounded" style="background:rgba(239,68,68,0.06); border:1px solid rgba(239,68,68,0.15); font-size:0.88rem;">
                                    {{ $patient->allergies }}
                                </div>
                            @else
                                <p class="text-muted small mb-0">No allergies on file.</p>
                            @endif
                        </div>
                        <div>
                            <label class="small font-weight-700 text-uppercase" style="color:var(--color-muted); letter-spacing:0.5px;">Chronic Conditions</label>
                            @if($hasChronic)
                                <div class="p-2 rounded" style="background:rgba(245,158,11,0.06); border:1px solid rgba(245,158,11,0.15); font-size:0.88rem;">
                                    {{ $patient->chronic_diseases }}
                                </div>
                            @else
                                <p class="text-muted small mb-0">No chronic conditions recorded.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── CONSULTATIONS TAB (Timeline) ── --}}
    <div class="tab-pane fade" id="consultations" role="tabpanel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 font-weight-bold">Consultation History</h6>
            <a href="{{ route('consultations.create') }}?patient_id={{ $patient->id }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="fas fa-plus mr-1"></i>New Consultation
            </a>
        </div>
        @if($patient->consultations->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-notes-medical fa-3x d-block mb-3" style="opacity:0.2;"></i>
                <p>No consultations yet.</p>
            </div>
        @else
        <div class="timeline">
            @foreach($patient->consultations->sortByDesc('date') as $consult)
            <div class="timeline-item">
                <div class="timeline-dot" style="background:var(--color-primary);">
                    <i class="fas fa-stethoscope" style="font-size:0.7rem;"></i>
                </div>
                <a href="{{ route('consultations.show', $consult) }}" class="text-decoration-none">
                    <div class="tl-card">
                        <div class="d-flex justify-content-between align-items-start flex-wrap mb-2" style="gap:8px;">
                            <div>
                                <div class="font-weight-700" style="font-size:0.9rem; color:var(--color-text); font-weight:700;">
                                    {{ $consult->date->format('l, M d Y') }}
                                    <span class="text-muted font-weight-normal ml-1" style="font-size:0.78rem;">{{ $consult->date->format('h:i A') }}</span>
                                </div>
                                <div style="font-size:0.76rem; color:var(--color-muted);">
                                    <i class="fas fa-user-md mr-1"></i>Dr. {{ $consult->doctor->name }}
                                </div>
                            </div>
                            @if($consult->next_visit_date)
                                @php $overdue = $consult->next_visit_date->isPast(); @endphp
                                <span class="badge badge-{{ $overdue ? 'danger' : 'info' }}" style="font-size:0.72rem;">
                                    <i class="far fa-calendar mr-1"></i>Follow-up: {{ $consult->next_visit_date->format('M d') }}
                                    @if($overdue) (overdue) @endif
                                </span>
                            @endif
                        </div>
                        @if($consult->diagnosis)
                            <div style="font-size:0.84rem;"><strong>Diagnosis:</strong> {{ $consult->diagnosis }}</div>
                        @endif
                        @if($consult->symptoms)
                            <div style="font-size:0.82rem; color:var(--color-muted); margin-top:4px;"><strong>Symptoms:</strong> {{ \Illuminate\Support\Str::limit($consult->symptoms, 100) }}</div>
                        @endif
                        @if($consult->prescriptions->count())
                            <div class="mt-2" style="font-size:0.75rem;">
                                <i class="fas fa-prescription-bottle mr-1 text-primary"></i>
                                {{ $consult->prescriptions->count() }} prescription(s)
                            </div>
                        @endif
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- ── APPOINTMENTS TAB ── --}}
    <div class="tab-pane fade" id="appointments" role="tabpanel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 font-weight-bold">Appointment History</h6>
            <a href="{{ route('appointments.create') }}?patient_id={{ $patient->id }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="fas fa-plus mr-1"></i>Schedule
            </a>
        </div>
        @forelse($patient->appointments->sortByDesc('appointment_date') as $appt)
        @php
            $bc = ['confirmed'=>'primary','completed'=>'success','cancelled'=>'danger'];
        @endphp
        <div class="d-flex align-items-center p-3 mb-2 rounded" style="border:1px solid var(--color-border); background:var(--color-surface);">
            <div class="mr-3" style="width:42px; height:42px; background:rgba(20,184,166,0.1); border-radius:10px; display:flex; align-items:center; justify-content:center; color:var(--color-primary); flex-shrink:0;">
                <i class="far fa-calendar-check"></i>
            </div>
            <div class="flex-grow-1">
                <strong style="font-size:0.88rem;">{{ \Carbon\Carbon::parse($appt->appointment_date)->format('l, M d Y') }}</strong>
                <br><span class="text-muted small"><i class="far fa-clock mr-1"></i>{{ \Carbon\Carbon::parse($appt->appointment_date)->format('h:i A') }}</span>
            </div>
            <span class="badge badge-{{ $bc[$appt->status] ?? 'secondary' }} text-uppercase px-3 py-2">{{ $appt->status }}</span>
            <a href="{{ route('appointments.edit', $appt) }}" class="btn btn-sm btn-secondary ml-2"><i class="fas fa-pen"></i></a>
        </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="fas fa-calendar-times fa-3x d-block mb-3" style="opacity:0.2;"></i>
                <p>No appointments recorded.</p>
            </div>
        @endforelse
    </div>

    {{-- ── BILLING TAB ── --}}
    <div class="tab-pane fade" id="invoices" role="tabpanel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 font-weight-bold">Billing & Invoices</h6>
            <a href="{{ route('invoices.create') }}?patient_id={{ $patient->id }}" class="btn btn-primary btn-sm rounded-pill px-3">
                <i class="fas fa-plus mr-1"></i>New Invoice
            </a>
        </div>
        @forelse($patient->invoices->sortByDesc('created_at') as $inv)
        <div class="d-flex align-items-center p-3 mb-2 rounded" style="border:1px solid var(--color-border); background:var(--color-surface);">
            <div class="mr-3" style="width:42px; height:42px; background:rgba(245,158,11,0.1); border-radius:10px; display:flex; align-items:center; justify-content:center; color:#f59e0b; flex-shrink:0;">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div class="flex-grow-1">
                <strong style="font-size:0.88rem;">Invoice #{{ $inv->id }}</strong>
                <br><span class="text-muted small">{{ $inv->created_at->format('M d, Y') }}</span>
            </div>
            <div class="text-right mr-3">
                <div class="font-weight-700">{{ number_format($inv->amount, 2) }} MAD</div>
                <span class="badge badge-{{ $inv->payment_status === 'paid' ? 'success' : 'warning' }}" style="font-size:0.65rem;">{{ strtoupper($inv->payment_status) }}</span>
            </div>
            <a href="{{ route('invoices.show', $inv) }}" class="btn btn-sm btn-secondary"><i class="fas fa-eye"></i></a>
        </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="fas fa-receipt fa-3x d-block mb-3" style="opacity:0.2;"></i>
                <p>No invoices yet.</p>
            </div>
        @endforelse
    </div>

</div>{{-- /tab-content --}}

@endsection

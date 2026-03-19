@extends('layouts.app')
@section('title', 'Consultation Records')

@section('content')
<style>
    .consult-row { transition: background 0.15s; }
    .consult-row:hover { background: #f0fdfa !important; }
    .diagnose-pill {
        display: inline-block; max-width: 180px;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        vertical-align: middle; font-size: 0.83rem;
    }
    .filter-bar { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .filter-bar .form-control, .filter-bar .custom-select {
        font-size: 0.83rem; height: 38px;
    }
    .overdue-badge { background: rgba(239,68,68,0.12); color: #ef4444; font-size: 0.65rem; padding: 2px 7px; border-radius: 20px; font-weight: 700; }
    .upcoming-badge { background: rgba(20,184,166,0.12); color: var(--color-primary); font-size: 0.65rem; padding: 2px 7px; border-radius: 20px; font-weight: 700; }
    .visit-avatar {
        width: 36px; height: 36px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.8rem; font-weight: 700; color: #fff; flex-shrink: 0;
        background: linear-gradient(135deg, #14b8a6, #0d9488);
    }
</style>

{{-- Header --}}
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0">Consultation Records</h1>
        <p class="mb-0 text-muted small mt-1">{{ $consultations->total() }} total consultations</p>
    </div>
</div>

{{-- Filter Bar --}}
<div class="card shadow mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('consultations.index') }}" class="filter-bar">
            <div style="position:relative; flex:1; min-width:200px;">
                <i class="fas fa-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--color-muted);font-size:0.82rem;pointer-events:none;"></i>
                <input type="text" name="search" class="form-control" placeholder="Search patient, doctor, diagnosis…"
                       value="{{ request('search') }}" style="padding-left:34px;">
            </div>
            <select name="doctor" class="custom-select" style="min-width:160px;">
                <option value="">All Doctors</option>
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}" {{ request('doctor') == $doc->id ? 'selected' : '' }}>
                        Dr. {{ $doc->name }}
                    </option>
                @endforeach
            </select>
            <select name="period" class="custom-select" style="min-width:130px;">
                <option value="">All Time</option>
                <option value="today" {{ request('period')=='today'?'selected':'' }}>Today</option>
                <option value="week" {{ request('period')=='week'?'selected':'' }}>This Week</option>
                <option value="month" {{ request('period')=='month'?'selected':'' }}>This Month</option>
            </select>
            <button type="submit" class="btn btn-primary" style="white-space:nowrap; height:38px; padding: 0 18px;">
                <i class="fas fa-filter mr-1"></i>Apply
            </button>
            @if(request()->hasAny(['search','doctor','period']))
                <a href="{{ route('consultations.index') }}" class="btn btn-secondary" style="height:38px; line-height:22px;">
                    <i class="fas fa-times mr-1"></i>Clear
                </a>
            @endif
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card shadow mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:0.85rem;">
                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="pl-4" style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.8px; color:var(--color-muted); font-weight:700; padding:12px 8px;">Date</th>
                        <th style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.8px; color:var(--color-muted); font-weight:700; padding:12px 8px;">Patient</th>
                        <th style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.8px; color:var(--color-muted); font-weight:700; padding:12px 8px;">Doctor</th>
                        <th style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.8px; color:var(--color-muted); font-weight:700; padding:12px 8px;">Diagnosis</th>
                        <th style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.8px; color:var(--color-muted); font-weight:700; padding:12px 8px;">Follow-up</th>
                        <th class="text-center" style="font-size:0.68rem; text-transform:uppercase; letter-spacing:0.8px; color:var(--color-muted); font-weight:700; padding:12px 8px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($consultations as $consultation)
                    @php
                        $isOverdue = $consultation->next_visit_date && $consultation->next_visit_date->isPast();
                        $isUpcoming = $consultation->next_visit_date && $consultation->next_visit_date->isFuture();
                        $pInitials = strtoupper(substr($consultation->patient->first_name,0,1).substr($consultation->patient->last_name,0,1));
                    @endphp
                    <tr class="consult-row" style="{{ $isOverdue ? 'background:rgba(239,68,68,0.025);' : '' }}">
                        <td class="pl-4" style="padding:12px 8px; vertical-align:middle; color:var(--color-muted);">
                            <strong style="color:var(--color-text);">{{ $consultation->date->format('M d, Y') }}</strong><br>
                            <span style="font-size:0.75rem;">{{ $consultation->date->format('h:i A') }}</span>
                        </td>
                        <td style="padding:12px 8px; vertical-align:middle;">
                            <div class="d-flex align-items-center" style="gap:10px;">
                                <div class="visit-avatar">{{ $pInitials }}</div>
                                <div>
                                    <a href="{{ route('patients.show', $consultation->patient_id) }}"
                                       class="font-weight-600 text-primary text-decoration-none"
                                       style="font-weight:600; font-size:0.85rem;">
                                        {{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }}
                                    </a>
                                    <br><span style="font-size:0.73rem; color:var(--color-muted);">#{{ $consultation->patient->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td style="padding:12px 8px; vertical-align:middle; color:var(--color-muted);">
                            <i class="fas fa-user-md mr-1"></i>Dr. {{ $consultation->doctor->name }}
                        </td>
                        <td style="padding:12px 8px; vertical-align:middle;">
                            @if($consultation->diagnosis)
                                <span class="diagnose-pill" title="{{ $consultation->diagnosis }}">
                                    {{ \Illuminate\Support\Str::limit($consultation->diagnosis, 38) }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td style="padding:12px 8px; vertical-align:middle;">
                            @if($consultation->next_visit_date)
                                @if($isOverdue)
                                    <span class="overdue-badge">
                                        <i class="fas fa-exclamation-circle mr-1"></i>Overdue · {{ $consultation->next_visit_date->format('M d') }}
                                    </span>
                                @elseif($isUpcoming)
                                    <span class="upcoming-badge">
                                        <i class="far fa-calendar mr-1"></i>{{ $consultation->next_visit_date->format('M d') }}
                                    </span>
                                @endif
                            @else
                                <span class="text-muted small">None</span>
                            @endif
                        </td>
                        <td class="text-center" style="padding:12px 8px; vertical-align:middle;">
                            <a href="{{ route('consultations.show', $consultation) }}"
                               class="btn btn-sm btn-secondary" style="font-size:0.75rem; padding:5px 12px;">
                                <i class="fas fa-eye mr-1"></i>View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5" style="color:var(--color-muted);">
                            <i class="fas fa-notes-medical fa-3x d-block mb-3" style="opacity:0.2;"></i>
                            No consultations found matching your filters.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($consultations->hasPages())
    <div class="px-4 py-3" style="border-top:1px solid var(--color-border);">
        {{ $consultations->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>

@endsection

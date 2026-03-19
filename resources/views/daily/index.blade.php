@extends('layouts.app')
@section('title', 'Daily Briefing')

@section('content')
<style>
    /* ── Daily Briefing Palette ── */
    .brief-card { border-radius: var(--radius-lg) !important; transition: none !important; }
    .brief-card:hover { transform: none !important; }
    .brief-card .card-header {
        background: transparent !important;
        border-bottom: 1px solid var(--color-border) !important;
        padding: 1rem 1.25rem !important;
        display: flex; align-items: center; gap: 10px;
    }
    .brief-card .card-header .section-icon {
        width: 34px; height: 34px;
        border-radius: 9px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.9rem; flex-shrink: 0;
    }
    .brief-card .card-header h6 { margin: 0; font-size: 0.88rem; font-weight: 700; color: var(--color-text); }
    .brief-card .card-header .count-badge {
        margin-left: auto;
        font-size: 0.72rem; font-weight: 700;
        padding: 3px 10px; border-radius: 20px;
    }
    /* Sub-items */
    .brief-item {
        display: flex; align-items: center; gap: 12px;
        padding: 0.7rem 1.25rem;
        border-bottom: 1px solid var(--color-border);
        transition: background 0.15s;
    }
    .brief-item:last-child { border-bottom: none; }
    .brief-item:hover { background: #f0fdfa; }
    .brief-item .patient-avatar {
        width: 36px; height: 36px; flex-shrink: 0;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem; font-weight: 700; color: #fff;
    }
    .brief-item .meta { flex: 1; min-width: 0; }
    .brief-item .meta strong { display: block; font-size: 0.85rem; font-weight: 600; color: var(--color-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .brief-item .meta span { font-size: 0.76rem; color: var(--color-muted); }
    /* Slot grid */
    .slot-grid { display: flex; flex-wrap: wrap; gap: 6px; padding: 1rem; }
    .slot-pill {
        padding: 4px 12px; border-radius: 20px; font-size: 0.76rem; font-weight: 600;
        background: rgba(20,184,166,0.1); color: var(--color-primary);
        border: 1px solid rgba(20,184,166,0.25);
        text-decoration: none; transition: all 0.2s;
        cursor: pointer;
    }
    .slot-pill:hover { background: var(--color-primary); color: #fff; text-decoration: none; }
    /* Stat cards row */
    .stat-mini {
        border-radius: var(--radius-md) !important;
        padding: 1rem 1.25rem;
        background: var(--color-surface);
        border: 1px solid var(--color-border);
        display: flex; align-items: center; gap: 14px;
        transition: none !important; box-shadow: var(--shadow-sm) !important;
    }
    .stat-mini:hover { transform: none !important; box-shadow: var(--shadow-sm) !important; }
    .stat-mini .stat-icon {
        width: 42px; height: 42px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem; flex-shrink: 0;
    }
    .stat-mini .stat-num { font-size: 1.4rem; font-weight: 800; line-height: 1; color: var(--color-text); }
    .stat-mini .stat-lbl { font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--color-muted); margin-top: 2px; }
    /* Avatar color seeds */
    .av-teal   { background: linear-gradient(135deg,#14b8a6,#0d9488); }
    .av-indigo { background: linear-gradient(135deg,#6366f1,#4f46e5); }
    .av-amber  { background: linear-gradient(135deg,#f59e0b,#d97706); }
    .av-rose   { background: linear-gradient(135deg,#f43f5e,#e11d48); }
    .empty-state { text-align: center; padding: 2rem 1rem; color: var(--color-muted); }
    .empty-state i { font-size: 2.2rem; opacity: 0.3; margin-bottom: 0.6rem; display: block; }
    .empty-state p { font-size: 0.83rem; margin: 0; }
    /* Section color helpers */
    .icon-today    { background: rgba(20,184,166,0.12); color: var(--color-primary); }
    .icon-tomorrow { background: rgba(99,102,241,0.12); color: #6366f1; }
    .icon-slots    { background: rgba(16,185,129,0.12); color: var(--color-success); }
    .icon-billing  { background: rgba(245,158,11,0.12); color: var(--color-warning); }
    .icon-recall   { background: rgba(59,130,246,0.12); color: var(--color-info); }
    .icon-stock    { background: rgba(239,68,68,0.12);  color: var(--color-danger); }
</style>

{{-- ── Page Header ── --}}
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-0">Daily Briefing</h1>
        <p class="mb-0" style="font-size:0.82rem; color:var(--color-muted); margin-top:2px;">
            <i class="far fa-calendar-check mr-1"></i>{{ now()->format('l, F j, Y') }}
        </p>
    </div>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
        <i class="fas fa-plus mr-1"></i> New Appointment
    </a>
</div>

{{-- ── Quick Stats Row ── --}}
<div class="row mb-4">
    <div class="col-6 col-md-2 mb-3">
        <div class="card stat-mini">
            <div class="stat-icon icon-today"><i class="fas fa-calendar-day"></i></div>
            <div>
                <div class="stat-num">{{ $stats['today_total'] }}</div>
                <div class="stat-lbl">Today Total</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2 mb-3">
        <div class="card stat-mini">
            <div class="stat-icon icon-today"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="stat-num">{{ $stats['today_completed'] }}</div>
                <div class="stat-lbl">Completed</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2 mb-3">
        <div class="card stat-mini">
            <div class="stat-icon icon-tomorrow"><i class="fas fa-arrow-right"></i></div>
            <div>
                <div class="stat-num">{{ $stats['tomorrow_total'] }}</div>
                <div class="stat-lbl">Tomorrow</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2 mb-3">
        <div class="card stat-mini">
            <div class="stat-icon icon-billing"><i class="fas fa-file-invoice-dollar"></i></div>
            <div>
                <div class="stat-num">{{ $stats['unpaid_count'] }}</div>
                <div class="stat-lbl">Unpaid Bills</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2 mb-3">
        <div class="card stat-mini">
            <div class="stat-icon icon-recall"><i class="fas fa-user-clock"></i></div>
            <div>
                <div class="stat-num">{{ $recallPatients->count() }}</div>
                <div class="stat-lbl">Recall Due</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2 mb-3">
        <div class="card stat-mini">
            <div class="stat-icon icon-stock"><i class="fas fa-boxes"></i></div>
            <div>
                <div class="stat-num">{{ $stats['low_stock_count'] }}</div>
                <div class="stat-lbl">Low Stock</div>
            </div>
        </div>
    </div>
</div>

{{-- SESSION FLASH --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

<div class="row">

    {{-- ══════════════════════════════════
         COLUMN LEFT (today + slots)
         ══════════════════════════════════ --}}
    <div class="col-lg-6 mb-4">

        {{-- 1. TODAY'S SCHEDULE --}}
        <div class="card brief-card shadow mb-4">
            <div class="card-header">
                <div class="section-icon icon-today"><i class="fas fa-calendar-day"></i></div>
                <h6>Today's Schedule</h6>
                <span class="count-badge badge-primary badge">{{ $todayAppointments->count() }}</span>
            </div>
            @if($todayAppointments->isEmpty())
                <div class="empty-state"><i class="fas fa-calendar-times"></i><p>No appointments today.</p></div>
            @else
                @foreach($todayAppointments as $appt)
                @php
                    $colors = ['av-teal','av-indigo','av-amber','av-rose'];
                    $av = $colors[$appt->patient_id % 4];
                    $t  = \Carbon\Carbon::parse($appt->appointment_date);
                    $now = now();
                    $isNext = $t->isFuture() && $t->diffInMinutes($now) <= 60 && $t->isFuture();
                @endphp
                <div class="brief-item">
                    <div class="patient-avatar {{ $av }}">
                        {{ strtoupper(substr($appt->patient->first_name,0,1) . substr($appt->patient->last_name,0,1)) }}
                    </div>
                    <div class="meta">
                        <strong>{{ $appt->patient->first_name }} {{ $appt->patient->last_name }}</strong>
                        <span><i class="far fa-clock mr-1"></i>{{ $t->format('h:i A') }}
                            &nbsp;·&nbsp;Dr. {{ $appt->doctor->name }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2" style="gap:6px;">
                        @if($isNext)
                            <span class="badge badge-warning" style="font-size:0.65rem;">Soon</span>
                        @endif
                        @php
                            $bc = ['confirmed'=>'primary','completed'=>'success','cancelled'=>'danger'];
                        @endphp
                        <span class="badge badge-{{ $bc[$appt->status] ?? 'secondary' }} text-uppercase" style="font-size:0.65rem;">{{ $appt->status }}</span>
                        <a href="{{ route('appointments.edit', $appt) }}" class="btn btn-sm btn-secondary" style="font-size:0.72rem; padding:3px 8px;">
                            <i class="fas fa-pen"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            @endif
        </div>

        {{-- 2. AVAILABLE SLOTS TOMORROW --}}
        <div class="card brief-card shadow">
            <div class="card-header">
                <div class="section-icon icon-slots"><i class="fas fa-clock"></i></div>
                <h6>Open Slots — {{ $tomorrow->format('D M j') }}</h6>
                <span class="count-badge badge-success badge">{{ count($availableSlots) }} free</span>
            </div>
            @if(empty($availableSlots))
                <div class="empty-state"><i class="fas fa-calendar-slash"></i><p>No available slots tomorrow.</p></div>
            @else
                <div class="slot-grid">
                    @foreach($availableSlots as $slot)
                        <a href="{{ route('appointments.create') }}?date={{ $tomorrow->format('Y-m-d') }}T{{ $slot }}"
                           class="slot-pill" title="Book at {{ $slot }}">
                            {{ $slot }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

    </div>{{-- /col-left --}}

    {{-- ══════════════════════════════════
         COLUMN RIGHT (reminders + billing + recall)
         ══════════════════════════════════ --}}
    <div class="col-lg-6 mb-4">

        {{-- 3. TOMORROW'S REMINDER CALL LIST --}}
        <div class="card brief-card shadow mb-4">
            <div class="card-header">
                <div class="section-icon icon-tomorrow"><i class="fas fa-phone-alt"></i></div>
                <h6>Reminder Calls — Tomorrow</h6>
                <span class="count-badge badge" style="background:rgba(99,102,241,0.12);color:#6366f1;">{{ $tomorrowAppointments->count() }} patients</span>
            </div>
            @if($tomorrowAppointments->isEmpty())
                <div class="empty-state"><i class="fas fa-phone-slash"></i><p>No confirmed appointments tomorrow.</p></div>
            @else
                @foreach($tomorrowAppointments as $appt)
                @php $av = $colors[$appt->patient_id % 4]; @endphp
                <div class="brief-item">
                    <div class="patient-avatar {{ $av }}">
                        {{ strtoupper(substr($appt->patient->first_name,0,1) . substr($appt->patient->last_name,0,1)) }}
                    </div>
                    <div class="meta">
                        <strong>{{ $appt->patient->first_name }} {{ $appt->patient->last_name }}</strong>
                        <span>
                            <i class="far fa-clock mr-1"></i>{{ \Carbon\Carbon::parse($appt->appointment_date)->format('h:i A') }}
                            @if($appt->patient->phone)
                                &nbsp;·&nbsp;<i class="fas fa-phone-alt mr-1"></i>{{ $appt->patient->phone }}
                            @endif
                        </span>
                    </div>
                    <div class="d-flex flex-column align-items-end" style="gap:4px;">
                        {{-- Mark reminded --}}
                        <form action="{{ route('daily.remind', $appt) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-success" style="font-size:0.72rem; padding:3px 9px;"
                                title="Mark as reminded">
                                <i class="fas fa-check mr-1"></i>Reminded
                            </button>
                        </form>
                        {{-- Reschedule --}}
                        <a href="{{ route('appointments.edit', $appt) }}" class="btn btn-sm btn-secondary" style="font-size:0.72rem; padding:3px 9px;">
                            <i class="fas fa-calendar-alt mr-1"></i>Reschedule
                        </a>
                    </div>
                </div>
                @endforeach
            @endif
        </div>

        {{-- 4. OUTSTANDING INVOICES --}}
        <div class="card brief-card shadow mb-4">
            <div class="card-header">
                <div class="section-icon icon-billing"><i class="fas fa-file-invoice-dollar"></i></div>
                <h6>Unpaid Invoices</h6>
                <span class="count-badge badge-warning badge">{{ $unpaidInvoices->count() }}</span>
            </div>
            @if($unpaidInvoices->isEmpty())
                <div class="empty-state"><i class="fas fa-receipt"></i><p>No outstanding invoices.</p></div>
            @else
                @foreach($unpaidInvoices as $inv)
                <div class="brief-item">
                    <div class="patient-avatar av-amber">
                        {{ strtoupper(substr($inv->patient->first_name,0,1) . substr($inv->patient->last_name,0,1)) }}
                    </div>
                    <div class="meta">
                        <strong>{{ $inv->patient->first_name }} {{ $inv->patient->last_name }}</strong>
                        <span><i class="fas fa-tag mr-1"></i>{{ number_format($inv->amount, 2) }} MAD
                            &nbsp;·&nbsp;Invoice #{{ $inv->id }}</span>
                    </div>
                    <a href="{{ route('invoices.show', $inv) }}"
                       class="btn btn-sm btn-warning" style="font-size:0.72rem; padding:3px 9px; color:#fff;">
                        <i class="fas fa-eye mr-1"></i>View
                    </a>
                </div>
                @endforeach
                @if($stats['unpaid_count'] > $unpaidInvoices->count())
                    <div class="text-center py-2">
                        <a href="{{ route('invoices.index') }}" class="text-primary" style="font-size:0.78rem;">
                            View all {{ $stats['unpaid_count'] }} unpaid invoices →
                        </a>
                    </div>
                @endif
            @endif
        </div>

    </div>{{-- /col-right --}}

</div>{{-- /row --}}

{{-- ══════════════════════════════════
     BOTTOM ROW (Recall + Low Stock + Pending Invoices)
     ══════════════════════════════════ --}}
<div class="row">

    {{-- 5. PATIENT RECALL LIST --}}
    <div class="col-lg-4 mb-4">
        <div class="card brief-card shadow h-100">
            <div class="card-header">
                <div class="section-icon icon-recall"><i class="fas fa-user-clock"></i></div>
                <h6>Patient Recall</h6>
                <span class="count-badge badge-info badge" style="background:rgba(59,130,246,0.12);color:#3b82f6;">90+ days away</span>
            </div>
            @if($recallPatients->isEmpty())
                <div class="empty-state"><i class="fas fa-users-slash"></i><p>All patients are up to date!</p></div>
            @else
                @foreach($recallPatients as $p)
                @php
                    $lastAppt = $p->appointments->first();
                    $daysSince = $lastAppt ? \Carbon\Carbon::parse($lastAppt->appointment_date)->diffInDays(now()) : '—';
                @endphp
                <div class="brief-item">
                    <div class="patient-avatar av-indigo">
                        {{ strtoupper(substr($p->first_name,0,1) . substr($p->last_name,0,1)) }}
                    </div>
                    <div class="meta">
                        <strong>{{ $p->first_name }} {{ $p->last_name }}</strong>
                        <span><i class="far fa-calendar mr-1"></i>Last visit: {{ is_numeric($daysSince) ? $daysSince . ' days ago' : '—' }}
                            @if($p->phone) &nbsp;·&nbsp;<i class="fas fa-phone-alt"></i> {{ $p->phone }} @endif
                        </span>
                    </div>
                    <a href="{{ route('appointments.create') }}?patient_id={{ $p->id }}"
                       class="btn btn-sm btn-secondary" style="font-size:0.7rem; padding:3px 8px;">
                        <i class="fas fa-calendar-plus"></i>
                    </a>
                </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- 6. LOW STOCK ALERTS --}}
    <div class="col-lg-4 mb-4">
        <div class="card brief-card shadow h-100">
            <div class="card-header">
                <div class="section-icon icon-stock"><i class="fas fa-boxes"></i></div>
                <h6>Low Stock Alerts</h6>
                <span class="count-badge badge-danger badge" style="background:rgba(239,68,68,0.12);color:#ef4444;">≤ 5 units</span>
            </div>
            @if($lowStock->isEmpty())
                <div class="empty-state"><i class="fas fa-warehouse"></i><p>All inventory is well stocked.</p></div>
            @else
                @foreach($lowStock as $item)
                <div class="brief-item">
                    <div class="section-icon icon-stock" style="width:34px;height:34px;border-radius:8px;flex-shrink:0;">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="meta">
                        <strong>{{ $item->name }}</strong>
                        <span>{{ $item->quantity }} {{ $item->unit ?? 'units' }} remaining</span>
                    </div>
                    @if($item->quantity == 0)
                        <span class="badge badge-danger" style="font-size:0.65rem;">OUT</span>
                    @else
                        <span class="badge badge-warning" style="font-size:0.65rem; color:#fff;">LOW</span>
                    @endif
                </div>
                @endforeach
                <div class="text-center py-2">
                    <a href="{{ route('inventory.index') }}" class="text-primary" style="font-size:0.78rem;">
                        Manage inventory →
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- 7. PENDING INVOICES (consultations without invoice) --}}
    <div class="col-lg-4 mb-4">
        <div class="card brief-card shadow h-100">
            <div class="card-header">
                <div class="section-icon icon-billing"><i class="fas fa-clipboard-list"></i></div>
                <h6>Unbilled Consultations</h6>
                <span class="count-badge badge-warning badge">{{ $pendingInvoices->count() }}</span>
            </div>
            @if($pendingInvoices->isEmpty())
                <div class="empty-state"><i class="fas fa-check-double"></i><p>All consultations have been billed.</p></div>
            @else
                @foreach($pendingInvoices as $cons)
                <div class="brief-item">
                    <div class="patient-avatar av-rose">
                        {{ strtoupper(substr($cons->patient->first_name,0,1) . substr($cons->patient->last_name,0,1)) }}
                    </div>
                    <div class="meta">
                        <strong>{{ $cons->patient->first_name }} {{ $cons->patient->last_name }}</strong>
                        <span>#{{ $cons->id }} &nbsp;·&nbsp; {{ \Carbon\Carbon::parse($cons->created_at)->format('M d') }}</span>
                    </div>
                    <a href="{{ route('invoices.create') }}?consultation_id={{ $cons->id }}"
                       class="btn btn-sm btn-amber btn-warning" style="font-size:0.7rem; padding:3px 9px; color:#fff;">
                        <i class="fas fa-plus mr-1"></i>Bill
                    </a>
                </div>
                @endforeach
            @endif
        </div>
    </div>

</div>{{-- /bottom row --}}

@endsection

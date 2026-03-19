@extends('layouts.app')

@section('title', 'Appointments Schedule')

@section('content')
<!-- Include FullCalendar CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<style>
    /* ═══════════════════════════════════════════
       FullCalendar — Premium Teal Design
       ═══════════════════════════════════════════ */

    /* ── Toolbar ── */
    .fc .fc-toolbar {
        padding: 4px 0 14px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .fc-toolbar-title {
        font-size: 1.05rem !important;
        font-weight: 700 !important;
        color: var(--color-text) !important;
        letter-spacing: -0.3px;
    }
    /* Add gaps between buttons within each group */
    .fc .fc-toolbar-chunk .fc-button-group {
        gap: 4px;
        display: inline-flex;
    }
    /* Space between separate chunks (left / center / right groups) */
    .fc .fc-toolbar-chunk {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* ── Nav buttons ── */
    .fc .fc-button-primary {
        background: var(--color-primary) !important;
        border-color: var(--color-primary) !important;
        border-radius: var(--radius-sm) !important;
        font-size: 0.78rem !important;
        font-weight: 600 !important;
        padding: 0.32rem 0.85rem !important;
        box-shadow: none !important;
        transition: all var(--transition) !important;
        animation: none !important;
    }
    .fc .fc-button-primary:hover {
        background: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(20,184,166,0.3) !important;
    }
    .fc .fc-button-primary:not(:disabled):active,
    .fc .fc-button-primary:not(:disabled).fc-button-active {
        background: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
    }
    .fc .fc-button-primary:focus {
        box-shadow: 0 0 0 3px var(--color-primary-glow) !important;
    }
    /* prev/next arrow buttons — smaller pill */
    .fc .fc-prev-button,
    .fc .fc-next-button {
        padding: 0.32rem 0.65rem !important;
        border-radius: var(--radius-sm) !important;
    }

    /* ── Grid lines ── */
    .fc td, .fc th { border-color: var(--color-border) !important; }
    .fc .fc-scrollgrid { border-color: var(--color-border) !important; border-radius: var(--radius-md); overflow: hidden; }
    .fc .fc-scrollgrid-section > td { border: none !important; }

    /* ── Column header ── */
    .fc .fc-col-header-cell {
        background: #f8fafc;
    }
    .fc .fc-col-header-cell-cushion {
        padding: 10px 4px;
        font-weight: 700;
        font-size: 0.68rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--color-muted);
        text-decoration: none !important;
    }

    /* ── Month grid ── */
    .fc .fc-daygrid-day-number {
        font-size: 0.82rem;
        font-weight: 500;
        color: var(--color-muted);
        text-decoration: none !important;
        padding: 6px 8px;
        transition: color 0.15s;
    }
    .fc .fc-daygrid-day:hover .fc-daygrid-day-number {
        color: var(--color-primary);
    }
    /* Today highlight — month */
    .fc .fc-daygrid-day.fc-day-today {
        background: rgba(20,184,166,0.05) !important;
    }
    .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
        background: var(--color-primary);
        color: #fff !important;
        border-radius: 50%;
        width: 26px;
        height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.78rem;
    }
    /* Weekend ← slightly dimmed */
    .fc .fc-day-sun .fc-daygrid-day-number,
    .fc .fc-day-sat .fc-daygrid-day-number {
        opacity: 0.55;
    }
    /* Other-month days */
    .fc .fc-day-other { background: rgba(0,0,0,0.012) !important; }
    .fc .fc-day-other .fc-daygrid-day-number { opacity: 0.35; }

    /* ── Time-grid (Week / Day view) ── */
    .fc .fc-timegrid-slot {
        height: 44px !important;
        border-color: var(--color-border) !important;
    }
    .fc .fc-timegrid-slot-minor {
        border-top-style: dashed !important;
        border-color: rgba(226,232,240,0.5) !important;
    }
    .fc .fc-timegrid-axis {
        padding: 0 8px 0 4px;
        font-size: 0.68rem;
        font-weight: 600;
        color: var(--color-muted);
        opacity: 0.7;
        text-align: right;
    }
    /* Today highlight — time grid */
    .fc .fc-timegrid-col.fc-day-today {
        background: rgba(20,184,166,0.04) !important;
    }
    /* Now indicator line */
    .fc .fc-timegrid-now-indicator-line {
        border-color: var(--color-primary) !important;
        border-width: 2px !important;
    }
    .fc .fc-timegrid-now-indicator-arrow {
        border-color: var(--color-primary) !important;
        border-top-color: transparent !important;
        border-bottom-color: transparent !important;
    }

    /* ── Events — ALL views ── */
    .fc-event {
        border: none !important;
        border-radius: 8px !important;
        cursor: pointer;
        transition: filter 0.15s, transform 0.15s;
    }
    .fc-event:hover {
        filter: brightness(1.08);
        transform: translateY(-1px);
    }
    /* Day grid event (month view) */
    .fc-daygrid-event {
        padding: 2px 8px !important;
        font-size: 0.76rem !important;
        font-weight: 600 !important;
        border-left: 3px solid rgba(0,0,0,0.15) !important;
    }
    /* Time grid event (week/day view) */
    .fc-timegrid-event {
        border-radius: 8px !important;
        padding: 4px 8px !important;
        font-size: 0.78rem !important;
        font-weight: 600 !important;
        border-left: 3px solid rgba(0,0,0,0.2) !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.12) !important;
    }
    .fc-timegrid-event .fc-event-title { font-weight: 600; }
    .fc-timegrid-event .fc-event-time {
        font-size: 0.68rem;
        opacity: 0.8;
        font-weight: 500;
        margin-bottom: 2px;
    }
    .fc-h-event .fc-event-main { color: inherit !important; }
    .fc-v-event .fc-event-main { color: inherit !important; }

    /* ── Misc ── */
    .fc .fc-cell-shaded, .fc .fc-day-disabled { background: var(--color-bg) !important; }

    /* ── Filter button group ── */
    .appt-filter-btn {
        border: 1.5px solid var(--color-border) !important;
        background: transparent !important;
        color: var(--color-muted) !important;
        font-size: 0.78rem !important;
        font-weight: 600 !important;
        padding: 0.3rem 0.85rem !important;
        border-radius: 0 !important;
        transition: all var(--transition) !important;
        letter-spacing: 0.3px;
    }
    .appt-filter-btn:first-child { border-radius: var(--radius-sm) 0 0 var(--radius-sm) !important; }
    .appt-filter-btn:last-child  { border-radius: 0 var(--radius-sm) var(--radius-sm) 0 !important; }
    .appt-filter-btn:hover {
        background: rgba(20,184,166,0.07) !important;
        border-color: var(--color-primary) !important;
        color: var(--color-primary) !important;
        transform: none !important;
        box-shadow: none !important;
    }
    .appt-filter-btn.active {
        background: var(--color-primary) !important;
        border-color: var(--color-primary) !important;
        color: #fff !important;
        box-shadow: 0 4px 14px rgba(20,184,166,0.3) !important;
        animation: none !important;
    }

    /* ── Table icon circle ── */
    .appt-icon-circle {
        width: 36px;
        height: 36px;
        background: rgba(20,184,166,0.1);
        color: var(--color-primary);
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
</style>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0">Appointments Schedule</h1>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm shadow-sm rounded-pill px-3">
        <i class="fas fa-plus fa-sm mr-1"></i> New Appointment
    </a>
</div>

<!-- Calendar Card -->
<div class="card shadow mb-4">
    <div class="card-header">
        <span class="font-weight-bold text-primary"><i class="fas fa-calendar-alt mr-2"></i>Clinic Calendar</span>
    </div>
    <div class="card-body">
        <div id="calendar"></div>
    </div>
</div>

<!-- List View Card -->
<div class="card shadow mb-4">
    <div class="card-header">
        <span class="font-weight-bold text-primary"><i class="fas fa-list-ul mr-2"></i>List View</span>

        <!-- Filters -->
        <div class="btn-group btn-group-sm">
            <a href="{{ route('appointments.index', ['filter' => 'today']) }}"
               class="btn appt-filter-btn {{ $filter === 'today' ? 'active' : '' }}">Today</a>
            <a href="{{ route('appointments.index', ['filter' => 'upcoming']) }}"
               class="btn appt-filter-btn {{ $filter === 'upcoming' ? 'active' : '' }}">Upcoming</a>
            <a href="{{ route('appointments.index', ['filter' => 'past']) }}"
               class="btn appt-filter-btn {{ $filter === 'past' ? 'active' : '' }}">Past</a>
        </div>
    </div>

    <div class="card-body px-0 py-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Date &amp; Time</th>
                        <th>Patient</th>
                        <th>Provider</th>
                        <th>Status</th>
                        <th>Notes</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="appt-icon-circle mr-3">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div>
                                        <strong class="text-gray-800">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</strong><br>
                                        <span class="text-muted small"><i class="far fa-clock mr-1"></i>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('h:i A') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('patients.show', $appointment->patient_id) }}" class="font-weight-bold text-primary text-decoration-none">
                                    <i class="fas fa-user-circle mr-1"></i> {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
                                </a><br>
                                <span class="text-muted small">ID: #{{ $appointment->patient->id }}</span>
                            </td>
                            <td>
                                <span class="text-gray-800"><i class="fas fa-user-md mr-1" style="color:var(--color-muted)"></i> Dr. {{ $appointment->doctor->name }}</span>
                            </td>
                            <td>
                                @php
                                    $badgeMap = [
                                        'confirmed'  => 'primary',
                                        'completed'  => 'success',
                                        'cancelled'  => 'danger',
                                    ];
                                    $badgeColor = $badgeMap[$appointment->status] ?? 'secondary';
                                @endphp
                                <span class="badge badge-pill badge-{{ $badgeColor }} px-3 py-2 text-uppercase" style="letter-spacing:0.5px; font-size:0.68rem;">
                                    {{ $appointment->status }}
                                </span>
                            </td>
                            <td class="text-muted">{{ \Illuminate\Support\Str::limit($appointment->notes, 35) ?: '—' }}</td>
                            <td class="text-center">
                                <div class="dropdown no-arrow">
                                    <a class="text-muted" href="#" role="button" id="dropdownMenuLink{{$appointment->id}}"
                                       data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                       style="padding: 6px 10px;">
                                        <i class="fas fa-ellipsis-v fa-sm fa-fw"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                         aria-labelledby="dropdownMenuLink{{$appointment->id}}">
                                        <div class="dropdown-header text-muted" style="font-size:0.72rem;">ACTIONS</div>
                                        <a class="dropdown-item" href="{{ route('appointments.edit', $appointment) }}">
                                            <i class="fas fa-pen fa-sm fa-fw mr-2 text-primary"></i> Edit
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form action="{{ route('appointments.destroy', $appointment) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Delete this appointment?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-trash fa-sm fa-fw mr-2 text-danger"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="mb-3 d-inline-block rounded-circle p-4" style="background:rgba(20,184,166,0.08);">
                                    <i class="fas fa-calendar-times fa-3x" style="color:var(--color-primary);opacity:0.4;"></i>
                                </div>
                                <h5 class="font-weight-bold text-gray-600">No {{ $filter }} appointments found.</h5>
                                <p class="mb-0 text-muted">Try selecting a different filter or schedule a new appointment.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($appointments->hasPages())
        <div class="px-4 py-3">
            {{ $appointments->appends(['filter' => $filter])->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',

            /* ── Layout ── */
            height: 'auto',
            expandRows: true,
            nowIndicator: true,          // shows the current time line in week/day view
            scrollTime: '08:00:00',      // scroll time-grid to 8am by default
            slotMinTime: '06:00:00',     // show from 6am
            slotMaxTime: '22:00:00',     // show until 10pm
            slotDuration: '00:30:00',    // 30-min slots
            allDaySlot: true,

            /* ── Toolbar ── */
            headerToolbar: {
                left:   'prev,next today',
                center: 'title',
                right:  'dayGridMonth,timeGridWeek,timeGridDay'
            },

            /* ── Events ── */
            events: '{{ route("appointments.events") }}',

            eventDidMount: function(info) {
                var statusColor = {
                    'Confirmed': '#14b8a6',
                    'Completed': '#10b981',
                    'Cancelled': '#ef4444',
                };
                var color = statusColor[info.event.extendedProps.status] || '#14b8a6';

                // Style time-grid events directly for a pill look
                info.el.style.borderRadius = '8px';

                var tooltipHTML = `
                    <div style="font-size:0.83rem; padding:4px 2px; line-height:1.7;">
                        <div><strong style="color:${color}">
                            <i class="fas fa-circle" style="font-size:0.45rem; vertical-align:middle; margin-right:4px;"></i>
                            ${info.event.extendedProps.status}
                        </strong></div>
                        <div><i class="fas fa-user-circle mr-1" style="opacity:0.6;"></i> ${info.event.extendedProps.patient}</div>
                        <div><i class="fas fa-user-md mr-1" style="opacity:0.6;"></i> ${info.event.extendedProps.doctor}</div>
                        <div><i class="far fa-clock mr-1" style="opacity:0.6;"></i> ${info.event.extendedProps.time}</div>
                    </div>
                `;
                $(info.el).tooltip({
                    title: tooltipHTML,
                    html: true,
                    placement: 'top',
                    trigger: 'hover',
                    animation: true,
                    container: 'body',
                    delay: { "show": 60, "hide": 80 }
                });
            },

            dateClick: function(info) {
                var dateOnly = info.dateStr.substring(0, 10);
                window.location.href = "{{ route('appointments.create') }}?date=" + dateOnly + "T09:00";
            },

            eventClick: function(info) {
                if (info.event.url) {
                    info.jsEvent.preventDefault();
                    window.location.href = info.event.url;
                }
            }
        });
        calendar.render();
    });
</script>
@endsection

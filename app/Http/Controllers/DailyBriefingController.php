<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\InventoryItem;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DailyBriefingController extends Controller
{
    public function index()
    {
        $today    = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        /* ── 1. TODAY'S SCHEDULE ──────────────────────────────── */
        $todayAppointments = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', $today)
            ->orderBy('appointment_date')
            ->get();

        /* ── 2. TOMORROW'S REMINDER LIST ─────────────────────── */
        $tomorrowAppointments = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', $tomorrow)
            ->where('status', 'confirmed')
            ->orderBy('appointment_date')
            ->get();

        /* ── 3. AVAILABLE SLOTS (tomorrow, 08:00 – 18:00) ───── */
        $tomorrowBooked = Appointment::whereDate('appointment_date', $tomorrow)
            ->where('status', '!=', 'cancelled')
            ->pluck('appointment_date')
            ->map(fn($d) => Carbon::parse($d)->format('H:i'))
            ->toArray();

        $allSlots = [];
        $slot = $tomorrow->copy()->setTime(8, 0);
        $end  = $tomorrow->copy()->setTime(18, 0);
        while ($slot < $end) {
            $allSlots[] = $slot->format('H:i');
            $slot->addMinutes(30);
        }
        $availableSlots = array_diff($allSlots, $tomorrowBooked);

        /* ── 4. PENDING FOLLOW-UPS ───────────────────────────── */
        // Patients with completed consultation but no invoice yet
        $pendingInvoices = Consultation::with('patient')
            ->doesntHave('invoice')
            ->latest()
            ->take(10)
            ->get();

        /* ── 5. OUTSTANDING (UNPAID) INVOICES ────────────────── */
        $unpaidInvoices = Invoice::with('patient')
            ->where('payment_status', 'unpaid')
            ->latest()
            ->take(10)
            ->get();

        /* ── 6. PATIENT RECALL LIST (no visit in 90+ days) ───── */
        $recallPatients = Patient::whereDoesntHave('appointments', function ($q) {
                $q->whereDate('appointment_date', '>=', Carbon::now()->subDays(90));
            })
            ->whereHas('appointments') // must have had at least one visit
            ->with(['appointments' => fn($q) => $q->latest('appointment_date')->limit(1)])
            ->latest()
            ->take(10)
            ->get();

        /* ── 7. LOW STOCK ALERTS ─────────────────────────────── */
        $lowStock = InventoryItem::where('quantity', '<=', 5)
            ->orderBy('quantity')
            ->take(8)
            ->get();

        /* ── 8. QUICK STATS ──────────────────────────────────── */
        $stats = [
            'today_total'     => $todayAppointments->count(),
            'today_confirmed' => $todayAppointments->where('status', 'confirmed')->count(),
            'today_completed' => $todayAppointments->where('status', 'completed')->count(),
            'tomorrow_total'  => $tomorrowAppointments->count(),
            'unpaid_count'    => Invoice::where('payment_status', 'unpaid')->count(),
            'low_stock_count' => InventoryItem::where('quantity', '<=', 5)->count(),
        ];

        return view('daily.index', compact(
            'todayAppointments',
            'tomorrowAppointments',
            'availableSlots',
            'pendingInvoices',
            'unpaidInvoices',
            'recallPatients',
            'lowStock',
            'stats',
            'tomorrow'
        ));
    }

    /**
     * Mark an appointment's reminder as sent (status update).
     * We reuse the appointment update endpoint — this just sets a note.
     */
    public function markReminded(Request $request, Appointment $appointment)
    {
        $notes = $appointment->notes ? $appointment->notes . ' | ✓ Reminder sent ' . now()->format('M d H:i') : '✓ Reminder sent ' . now()->format('M d H:i');
        $appointment->update(['notes' => $notes]);
        return back()->with('success', 'Patient marked as reminded.');
    }
}

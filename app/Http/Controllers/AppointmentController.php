<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function events()
    {
        $appointments = Appointment::with(['patient', 'doctor'])->get();
        $events = $appointments->map(function ($app) {
            return [
                'id' => $app->id,
                'title' => \Carbon\Carbon::parse($app->appointment_date)->format('H:i') . ' ' . $app->patient->first_name . ' ' . $app->patient->last_name,
                'start' => $app->appointment_date,
                'url' => route('appointments.edit', $app->id),
                'color' => $app->status === 'completed' ? '#10b981' : ($app->status === 'cancelled' ? '#ef4444' : '#14b8a6'),
                'extendedProps' => [
                    'patient' => $app->patient->first_name . ' ' . $app->patient->last_name,
                    'doctor' => 'Dr. ' . $app->doctor->name,
                    'time' => \Carbon\Carbon::parse($app->appointment_date)->format('h:i A'),
                    'status' => ucfirst($app->status)
                ]
            ];
        });

        return response()->json($events);
    }

    public function index(Request $request)
    {
        $filter = $request->get('filter', 'upcoming');
        $query = Appointment::with(['patient', 'doctor']);

        if ($filter === 'today') {
            $query->whereDate('appointment_date', Carbon::today());
        } elseif ($filter === 'upcoming') {
            $query->whereDate('appointment_date', '>=', Carbon::today())
                  ->orderBy('appointment_date', 'asc');
        } elseif ($filter === 'past') {
            $query->whereDate('appointment_date', '<', Carbon::today())
                  ->orderBy('appointment_date', 'desc');
        }

        $appointments = $query->paginate(20);
        return view('appointments.index', compact('appointments', 'filter'));
    }

    public function create(Request $request)
    {
        $patients = Patient::orderBy('first_name')->get();
        $doctors = User::where('role', 'doctor')->get();
        
        $selectedPatient = $request->get('patient_id');
        $selectedDate = $request->get('date');
        
        return view('appointments.create', compact('patients', 'doctors', 'selectedPatient', 'selectedDate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'user_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:now',
            'notes' => 'nullable|string',
        ]);

        $validated['status'] = 'confirmed';
        
        Appointment::create($validated);

        return redirect()->route('appointments.index')->with('success', 'Appointment scheduled successfully.');
    }

    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('first_name')->get();
        $doctors = User::where('role', 'doctor')->get();
        
        return view('appointments.edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date',
            'status' => 'required|in:confirmed,cancelled,completed',
            'notes' => 'nullable|string',
        ]);

        $appointment->update($validated);

        return redirect()->route('appointments.index')->with('success', 'Appointment updated.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted.');
    }
}

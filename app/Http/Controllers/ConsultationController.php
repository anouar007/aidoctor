<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Consultation;
use App\Models\Patient;
use Carbon\Carbon;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $query = Consultation::with(['patient', 'doctor']);

        // Search by patient name or diagnosis
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('diagnosis', 'like', "%{$search}%")
                  ->orWhere('symptoms', 'like', "%{$search}%")
                  ->orWhereHas('patient', fn($p) => $p->where('first_name','like',"%{$search}%")->orWhere('last_name','like',"%{$search}%"))
                  ->orWhereHas('doctor', fn($d) => $d->where('name','like',"%{$search}%"));
            });
        }

        // Filter by doctor
        if ($request->filled('doctor')) {
            $query->where('user_id', $request->input('doctor'));
        }

        // Time period filter
        if ($request->filled('period')) {
            $period = $request->input('period');
            if ($period === 'today')  $query->whereDate('date', Carbon::today());
            if ($period === 'week')   $query->whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            if ($period === 'month')  $query->whereMonth('date', Carbon::now()->month);
        }

        $consultations = $query->latest('date')->paginate(20);
        $doctors = \App\Models\User::where('role', 'doctor')->orderBy('name')->get();

        return view('consultations.index', compact('consultations', 'doctors'));
    }


    public function create(Request $request)
    {
        $patient = Patient::findOrFail($request->patient_id);
        return view('consultations.create', compact('patient'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'symptoms' => 'required|string',
            'diagnosis' => 'nullable|string',
            'treatments_performed' => 'nullable|string',
            'notes' => 'nullable|string',
            'next_visit_date' => 'nullable|date|after:today',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['date'] = Carbon::now();

        $consultation = Consultation::create($validated);

        return redirect()->route('consultations.show', $consultation)->with('success', 'Consultation created. You can now add prescriptions or lab tests.');
    }

    public function show(Consultation $consultation)
    {
        $consultation->load(['patient', 'doctor', 'prescriptions', 'tests']);
        return view('consultations.show', compact('consultation'));
    }

    public function edit(Consultation $consultation)
    {
        return view('consultations.edit', compact('consultation'));
    }

    public function update(Request $request, Consultation $consultation)
    {
        $validated = $request->validate([
            'symptoms' => 'required|string',
            'diagnosis' => 'nullable|string',
            'treatments_performed' => 'nullable|string',
            'notes' => 'nullable|string',
            'next_visit_date' => 'nullable|date|after_or_equal:today',
        ]);

        $consultation->update($validated);

        return redirect()->route('consultations.show', $consultation)->with('success', 'Consultation updated successfully.');
    }

    public function destroy(Consultation $consultation)
    {
        $patientId = $consultation->patient_id;
        $consultation->delete();
        return redirect()->route('patients.show', $patientId)->with('success', 'Consultation deleted.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Prescription;
use App\Models\Consultation;
use Barryvdh\DomPDF\Facade\Pdf;

class PrescriptionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'consultation_id' => 'required|exists:consultations,id',
            'medicine_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'duration' => 'required|string|max:255',
            'instructions' => 'nullable|string',
        ]);

        Prescription::create($validated);

        // Auto-deduct from inventory if item exists and is medicine
        $inventoryItem = \App\Models\InventoryItem::where('name', 'like', $validated['medicine_name'])
                                                    ->where('type', 'medicine')
                                                    ->first();
        if ($inventoryItem && $inventoryItem->quantity > 0) {
            $inventoryItem->decrement('quantity', 1);
        }

        return back()->with('success', 'Medicine added to prescription.');
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return back()->with('success', 'Medicine removed from prescription.');
    }

    public function generatePdf(Consultation $consultation)
    {
        $consultation->load(['patient', 'doctor', 'prescriptions']);
        
        $pdf = Pdf::loadView('prescriptions.pdf', compact('consultation'));
        
        return $pdf->stream('prescription_' . $consultation->id . '.pdf');
    }
}

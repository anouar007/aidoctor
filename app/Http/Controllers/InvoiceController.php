<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Consultation;
use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with(['patient', 'consultation'])->latest()->paginate(20);
        return view('invoices.index', compact('invoices'));
    }

    public function create(Request $request)
    {
        $consultationId = $request->get('consultation_id');
        $consultation = null;
        $patients = Patient::orderBy('first_name')->get();

        if ($consultationId) {
            $consultation = Consultation::with('patient')->findOrFail($consultationId);
        }
        
        return view('invoices.create', compact('patients', 'consultation'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'consultation_id' => 'nullable|exists:consultations,id|unique:invoices,consultation_id',
            'amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:paid,unpaid',
            'payment_method' => 'nullable|string',
        ]);

        $invoice = Invoice::create($validated);

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice generated successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'consultation', 'payments']);
        return view('invoices.show', compact('invoice'));
    }


    public function edit(Invoice $invoice)
    {
        // For simplicity, we can just allow marking as paid directly from show.
        // We will pass the full edit view just in case.
        $patients = Patient::orderBy('first_name')->get();
        return view('invoices.edit', compact('invoice', 'patients'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:paid,unpaid',
            'payment_method' => 'nullable|string',
        ]);

        $invoice->update($validated);

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }

    public function generatePdf(Invoice $invoice)
    {
        $invoice->load(['patient', 'consultation.doctor']);
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));
        return $pdf->stream('invoice_' . $invoice->id . '.pdf');
    }
}

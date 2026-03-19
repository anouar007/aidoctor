<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Store a new partial payment for an invoice.
     */
    public function store(Request $request, Invoice $invoice)
    {
        $remaining = (float) $invoice->amount - $invoice->payments()->sum('amount');

        $validated = $request->validate([
            'amount' => [
                'required', 'numeric', 'min:0.01',
                function ($attr, $val, $fail) use ($remaining) {
                    if ((float)$val > $remaining + 0.001) {
                        $fail("Payment of {$val} MAD exceeds the remaining balance of " . number_format($remaining, 2) . " MAD.");
                    }
                }
            ],
            'payment_method' => 'required|string|max:100',
            'payment_date'   => 'required|date',
            'notes'          => 'nullable|string|max:500',
        ]);

        $invoice->payments()->create($validated);

        // Refresh the relationship and recalculate status
        $invoice->load('payments');
        $invoice->recalculateStatus();

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Payment of ' . number_format($validated['amount'], 2) . ' MAD recorded successfully.');
    }

    /**
     * Delete a payment installment.
     */
    public function destroy(Invoice $invoice, Payment $payment)
    {
        // Ensure the payment belongs to this invoice
        if ($payment->invoice_id !== $invoice->id) {
            abort(403);
        }

        $payment->delete();

        // Recalculate status after deletion
        $invoice->load('payments');
        $invoice->recalculateStatus();

        return redirect()
            ->route('invoices.show', $invoice)
            ->with('success', 'Payment entry deleted and balance updated.');
    }
}

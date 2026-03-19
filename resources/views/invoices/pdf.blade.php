<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #INV-{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        body { font-family: sans-serif; padding: 30px; color: #333; }
        .header { display: table; width: 100%; border-bottom: 2px solid #0d47a1; padding-bottom: 20px; margin-bottom: 30px; }
        .company-info { display: table-cell; vertical-align: bottom; }
        .invoice-info { display: table-cell; text-align: right; vertical-align: bottom; }
        
        .clinic-name { font-size: 28px; color: #0d47a1; font-weight: bold; margin: 0; }
        .clinic-desc { font-size: 14px; color: #666; margin: 5px 0 0; }
        
        .invoice-title { font-size: 32px; color: #333; margin: 0; letter-spacing: 2px; }
        .invoice-details { font-size: 14px; color: #666; margin-top: 5px; }
        
        .row { width: 100%; clear: both; margin-bottom: 30px; display: table; }
        .col-half { display: table-cell; width: 50%; }
        
        h4 { margin: 0 0 10px 0; font-size: 16px; color: #0d47a1; border-bottom: 1px solid #ddd; padding-bottom: 5px; display: inline-block; }
        p { margin: 0 0 5px 0; font-size: 14px; }
        
        table.items { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table.items th, table.items td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        table.items th { background-color: #f4f7fb; color: #0d47a1; }
        table.items th.right, table.items td.right { text-align: right; }
        
        .totals { margin-top: 30px; width: 40%; float: right; border-collapse: collapse; }
        .totals td { padding: 8px; font-size: 14px; }
        .totals-label { text-align: right; font-weight: bold; color: #666; }
        .totals-col { text-align: right; font-weight: bold; }
        .grand-total td { font-size: 20px; color: #0d47a1; border-top: 2px solid #0d47a1; padding-top: 15px; }
        
        .status-stamp { margin-top: 50px; font-size: 24px; font-weight: bold; padding: 10px 20px; border: 4px solid; display: inline-block; border-radius: 10px; opacity: 0.8; transform: rotate(-15deg); }
        .stamp-paid { color: #2e7d32; border-color: #2e7d32; }
        .stamp-unpaid { color: #c62828; border-color: #c62828; }
        
        .footer { margin-top: 100px; text-align: center; color: #888; font-size: 12px; border-top: 1px solid #ddd; padding-top: 20px; }
    </style>
</head>
<body>

<div class="header">
    <div class="company-info">
        <h1 class="clinic-name">AIDoctor Clinic</h1>
        <p class="clinic-desc">123 Medical Center Blvd<br>Health City, ST 12345<br>Phone: (555) 123-4567</p>
    </div>
    <div class="invoice-info">
        <h1 class="invoice-title">INVOICE</h1>
        <div class="invoice-details">
            <p><strong>#INV-{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</strong></p>
            <p>Date: {{ $invoice->created_at->format('M d, Y') }}</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-half">
        <h4>BILL TO</h4>
        <p><strong>{{ $invoice->patient->first_name }} {{ $invoice->patient->last_name }}</strong></p>
        <p>Patient ID: #{{ $invoice->patient_id }}</p>
        <p>Phone: {{ $invoice->patient->phone }}</p>
    </div>
    <div class="col-half" style="text-align: right;">
        @if($invoice->consultation)
            <h4>REFERENCE</h4>
            <p>Consultation rendered on</p>
            <p><strong>{{ $invoice->consultation->date->format('M d, Y') }}</strong></p>
            <p>by Dr. {{ $invoice->consultation->doctor->name }}</p>
        @endif
    </div>
</div>

<div style="clear: both;"></div>

<table class="items">
    <thead>
        <tr>
            <th>Description</th>
            <th class="right">Amount</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>
                <strong>Medical Services & Consultation</strong>
            </td>
            <td class="right">${{ number_format($invoice->amount, 2) }}</td>
        </tr>
    </tbody>
</table>

<div style="clear: both; margin-top: 30px;">
    <div style="float: left; width: 50%;">
        <div class="status-stamp {{ $invoice->payment_status === 'paid' ? 'stamp-paid' : 'stamp-unpaid' }}">
            {{ strtoupper($invoice->payment_status) }}
        </div>
        @if($invoice->payment_status === 'paid' && $invoice->payment_method)
            <p style="margin-top: 10px; font-weight:bold;">Paid via {{ $invoice->payment_method }}</p>
        @endif
    </div>
    
    <table class="totals">
        <tr>
            <td class="totals-label">Subtotal:</td>
            <td class="totals-col">${{ number_format($invoice->amount, 2) }}</td>
        </tr>
        <tr>
            <td class="totals-label">Tax:</td>
            <td class="totals-col">$0.00</td>
        </tr>
        <tr class="grand-total">
            <td class="totals-label">TOTAL:</td>
            <td class="totals-col">${{ number_format($invoice->amount, 2) }}</td>
        </tr>
    </table>
</div>

<div style="clear: both;"></div>

<div class="footer">
    Thank you for choosing AIDoctor Clinic for your healthcare needs. <br>
    Please contact us if you have any questions concerning this invoice.
</div>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Prescription</title>
    <style>
        body { font-family: sans-serif; padding: 20px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #0d47a1; padding-bottom: 10px; margin-bottom: 20px; }
        .clinic-name { font-size: 24px; color: #0d47a1; font-weight: bold; margin: 0; }
        .clinic-sub { font-size: 14px; color: #666; margin: 5px 0 0; }
        .row { width: 100%; clear: both; margin-bottom: 15px; }
        .col-half { width: 48%; float: left; }
        .col-right { float: right; }
        h4 { margin: 0 0 5px 0; font-size: 14px; color: #0d47a1; }
        p { margin: 0 0 3px 0; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background-color: #f4f7fb; color: #0d47a1; }
        .signature { margin-top: 50px; text-align: right; }
        .signature-line { border-top: 1px solid #333; width: 200px; display: inline-block; margin-top: 40px; }
        .rx-logo { font-size: 40px; color: #00b0ff; font-weight: bold; margin: 20px 0; }
    </style>
</head>
<body>

<div class="header">
    <h1 class="clinic-name">AIDoctor Clinic</h1>
    <p class="clinic-sub">123 Medical Center Blvd, Health City | Phone: (555) 123-4567</p>
</div>

<div class="row">
    <div class="col-half">
        <h4>Doctor Details:</h4>
        <p><strong>Dr. {{ $consultation->doctor->name }}</strong></p>
        <p>Date: {{ $consultation->date->format('M d, Y') }}</p>
    </div>
    <div class="col-half col-right">
        <h4>Patient Details:</h4>
        <p><strong>{{ $consultation->patient->first_name }} {{ $consultation->patient->last_name }}</strong></p>
        <p>Age/Gender: {{ \Carbon\Carbon::parse($consultation->patient->date_of_birth)->age }} yrs / {{ $consultation->patient->gender }}</p>
        <p>ID: #{{ $consultation->patient->id }}</p>
    </div>
</div>

<div style="clear: both;"></div>

<div class="rx-logo">Rx</div>

<table>
    <thead>
        <tr>
            <th>Medicine Name</th>
            <th>Dosage</th>
            <th>Duration</th>
            <th>Instructions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($consultation->prescriptions as $rx)
            <tr>
                <td><strong>{{ $rx->medicine_name }}</strong></td>
                <td>{{ $rx->dosage }}</td>
                <td>{{ $rx->duration }}</td>
                <td>{{ $rx->instructions ?: '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="signature">
    <div class="signature-line"></div>
    <p>Dr. {{ $consultation->doctor->name }}'s Signature</p>
</div>

</body>
</html>

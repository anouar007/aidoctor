<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Clinic Analytics Report</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #005bea; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #005bea; margin: 0; }
        .stats-grid { width: 100%; margin-bottom: 40px; border-collapse: collapse; }
        .stats-grid td { padding: 15px; border: 1px solid #e2e8f0; text-align: center; width: 33%; }
        .stats-grid h3 { margin: 0; color: #64748b; font-size: 14px; text-transform: uppercase; }
        .stats-grid p { margin: 5px 0 0; font-size: 24px; font-weight: bold; color: #0f172a; }
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        table.data-table th, table.data-table td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        table.data-table th { background-color: #f8fafc; font-weight: bold; }
        .section-title { color: #005bea; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>AIDoctor Analytics Report</h1>
        <p>Generated on {{ date('F d, Y') }}</p>
    </div>

    <table class="stats-grid">
        <tr>
            <td>
                <h3>Total Patients</h3>
                <p>{{ number_format($stats['total_patients']) }}</p>
            </td>
            <td>
                <h3>Total Consultations</h3>
                <p>{{ number_format($stats['total_consultations']) }}</p>
            </td>
            <td>
                <h3>Lifetime Revenue</h3>
                <p>${{ number_format($stats['total_revenue'], 2) }}</p>
            </td>
        </tr>
    </table>

    <h2 class="section-title">Revenue (Last 6 Months)</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>Month</th>
                <th>Revenue Generated</th>
            </tr>
        </thead>
        <tbody>
            @foreach($revenueData as $data)
            <tr>
                <td>{{ date('F Y', strtotime($data->month . '-01')) }}</td>
                <td>${{ number_format($data->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2 class="section-title">Consultations (Last 6 Months)</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>Month</th>
                <th>Total Consultations</th>
            </tr>
        </thead>
        <tbody>
            @foreach($consultationData as $data)
            <tr>
                <td>{{ date('F Y', strtotime($data->month . '-01')) }}</td>
                <td>{{ number_format($data->total) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div style="text-align: center; margin-top: 50px; font-size: 12px; color: #94a3b8;">
        This is a system-generated analytics report from AIDoctor.
    </div>
</body>
</html>

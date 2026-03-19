<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Invoice;
use App\Models\Consultation;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        // 1. Revenue by Month (Last 6 Months)
        $revenueData = Invoice::select(
            DB::raw('SUM(amount) as total'),
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month")
        )
        ->where('payment_status', 'paid')
        ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // 2. Consultations by Month
        $consultationData = Consultation::select(
            DB::raw('COUNT(id) as total'),
            DB::raw("DATE_FORMAT(date, '%Y-%m') as month")
        )
        ->where('date', '>=', now()->subMonths(5)->startOfMonth())
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        // 3. Patient Demographics (Gender)
        $genderData = Patient::select(
            DB::raw('COUNT(id) as total'),
            'gender'
        )
        ->groupBy('gender')
        ->get();

        return view('reports.index', compact('revenueData', 'consultationData', 'genderData'));
    }

    public function exportPdf()
    {
        // A generic PDF snapshot of the stats 
        $revenueData = Invoice::select(DB::raw('SUM(amount) as total'), DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"))->where('payment_status', 'paid')->groupBy('month')->orderBy('month', 'desc')->take(6)->get();
        $consultationData = Consultation::select(DB::raw('COUNT(id) as total'), DB::raw("DATE_FORMAT(date, '%Y-%m') as month"))->groupBy('month')->orderBy('month', 'desc')->take(6)->get();
        $stats = [
            'total_patients' => Patient::count(),
            'total_revenue' => Invoice::where('payment_status', 'paid')->sum('amount'),
            'total_consultations' => Consultation::count()
        ];
        
        $pdf = Pdf::loadView('reports.pdf', compact('revenueData', 'consultationData', 'stats'));
        return $pdf->download('clinic_analytics_report_' . date('Y_m_d') . '.pdf');
    }
}

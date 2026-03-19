<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Consultation;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients = Patient::count();
        
        $todaysAppointments = Appointment::whereDate('appointment_date', Carbon::today())->count();
        
        $monthlyRevenue = Invoice::where('payment_status', 'paid')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('amount');
            
        $recentConsultations = Consultation::with(['patient', 'doctor'])
            ->latest()
            ->take(5)
            ->get();

        $todaysAppointmentList = Appointment::with(['patient', 'doctor'])
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_date')
            ->get();

        $lowStockItems = \App\Models\InventoryItem::whereColumn('quantity', '<=', 'minimum_stock_level')->get();
        $lowStockCount = $lowStockItems->count();

        return view('dashboard', compact(
            'totalPatients', 
            'todaysAppointments', 
            'monthlyRevenue', 
            'recentConsultations',
            'lowStockCount',
            'lowStockItems',
            'todaysAppointmentList'
        ));

    }
}

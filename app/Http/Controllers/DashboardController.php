<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'available_vehicles' => Vehicle::where('status', 'available')->count(),
            'active_rentals' => Rental::where('status', 'active')->count(),
            'revenue_today' => Payment::whereDate('paid_at', today())->sum('amount'),
        ];

        $activeRentals = Rental::with(['vehicle', 'customer'])
            ->where('status', 'active')
            ->orderBy('start_date')
            ->limit(5)
            ->get();

        $recentRentals = Rental::with(['vehicle', 'customer'])->latest()->limit(5)->get();
        $recentLogs = ActivityLog::with('user')->latest()->limit(8)->get();

        return view('dashboard', compact('stats', 'activeRentals', 'recentRentals', 'recentLogs'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\IPRecord;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Sample monthly applications data (replace with database queries if needed)
        $monthlyApplications = collect([
            ['tribe' => 'Aeta', 'count' => 5],
            ['tribe' => 'Ilongot', 'count' => 3],
            ['tribe' => 'Dumagat', 'count' => 7],
        ]);

        // Extract labels and data for the chart
        $chartLabels = $monthlyApplications->pluck('tribe');  // ["Aeta", "Ilongot", "Dumagat"]
        $chartData = $monthlyApplications->pluck('count');    // [5, 3, 7]

        return view('dashboard', [
            'totalUsers' => User::count(),
            'totalIPRecords' => IPRecord::count(),
            'totalCOC' => 0,          // Replace with real COC count if needed
            'totalPending' => 0,      // Replace with real pending count if needed
            'monthlyApplications' => $monthlyApplications,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
        ]);
    }
}

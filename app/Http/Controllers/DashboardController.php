<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\IpRecord;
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
       $chartLabels = $monthlyApplications->pluck('tribe');
$chartData = $monthlyApplications->pluck('count');

return view('dashboard', [
    'totalUsers' => User::count(),
    'totalIpRecords' => IpRecord::count(),
    'totalCOC' => 0,
    'totalPending' => 0,
    'monthlyApplications' => $monthlyApplications,
    'chartLabels' => $chartLabels,
    'chartData' => $chartData,
]);

    }
}

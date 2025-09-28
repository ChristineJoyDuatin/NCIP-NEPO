<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\IpRecord;
use Illuminate\Http\Request;
use App\Models\CocApplication;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     *
     * @return \Illuminate\View\View
     */
   
public function index()
{
    $applications = CocApplication::all();

    $tribeCounts = [];

    foreach ($applications as $app) {
        $tribe = strtolower(trim($app->tribe ?? 'Unknown')); // normalize and remove extra spaces
        $tribeCounts[$tribe] = ($tribeCounts[$tribe] ?? 0) + 1;
    }

    $chartLabels = array_map('ucfirst', array_keys($tribeCounts));
    $chartData = array_values($tribeCounts);

    return view('dashboard', [
        'totalUsers' => User::count(),
        'totalIpRecords' => IpRecord::count(),
        'totalCOC' => CocApplication::count(),
        'totalPending' => CocApplication::where('coc_status', 'pending')->count(),
        'chartLabels' => $chartLabels,
        'chartData' => $chartData,
    ]);
}

}

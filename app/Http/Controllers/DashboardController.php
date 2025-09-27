<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\IPRecord; // <-- Import mo ito!
use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index()
{
    $monthlyApplications = collect([
        ['tribe' => 'Aeta', 'count' => 5],
        ['tribe' => 'Ilongot', 'count' => 3],
        ['tribe' => 'Dumagat', 'count' => 7],
    ]);

    $chartLabels = $monthlyApplications->pluck('tribe');  // ["Aeta", "Ilongot", "Dumagat"]
    $chartData = $monthlyApplications->pluck('count');    // [5, 3, 7]

    return view('dashboard', [
        'totalUsers' => User::count(),
        'totalIPRecords' => IPRecord::count(),
        'totalCOC' => 0,
        'totalPending' => 0,
        'monthlyApplications' => $monthlyApplications,
        'chartLabels' => $chartLabels,
        'chartData' => $chartData,
    ]);
}

}

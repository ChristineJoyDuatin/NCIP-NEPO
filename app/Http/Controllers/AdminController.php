<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\IPRecord;
use Illuminate\Http\Request;

class AdminController extends Controller
{
public function index()
{
    $totalUsers = User::count();
    $totalIPRecords = IPRecord::count();
    $totalCOC = IPRecord::where('status', 'COC Issued')->count();
    $totalPending = IPRecord::where('status', 'Pending')->count();
    $monthlyApplications = IPRecord::selectRaw('tribe, COUNT(*) as count')
        ->groupBy('tribe')
        ->get();

    return view('dashboard', compact(
        'totalUsers',
        'totalIPRecords',
        'totalCOC',
        'totalPending',
        'monthlyApplications'
    ));
    }
}
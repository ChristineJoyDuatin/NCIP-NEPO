<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CocApplication;

class CocController extends Controller
{
    public function view($id)
    {
        $coc = CocApplication::with('applicant')->findOrFail($id);
        return view('admin.coc.view', compact('coc'));
    }
}

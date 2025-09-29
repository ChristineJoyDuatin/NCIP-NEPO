<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CocApplication;

class CocController extends Controller
{
    public function viewCoc($id)
    {
        $coc = CocApplication::with('applicant')->findOrFail($id);

        if ($coc->status !== 'Approved') {
            return redirect()
                ->back()
                ->with('error', 'This COC is not yet approved.');
        }

        return view('admin.coc.view', compact('coc'));
    }
}

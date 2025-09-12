<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class COCController extends Controller
{
    // Display the COC application form
    public function showForm()
    {
        return view('applicant.coc.coc_application-form');
    }
}

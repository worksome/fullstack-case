<?php

namespace App\Http\Controllers;

use App\Models\CompanyFreelancer;
use Illuminate\Http\Request;

class TrustedContactsController extends Controller
{
    public function index()
    {
        $contacts = CompanyFreelancer::with('freelancer')->get();

        return view('trusted-contacts', compact('contacts'));
    }
}

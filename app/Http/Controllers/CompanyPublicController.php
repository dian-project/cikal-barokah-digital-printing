<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;

class CompanyPublicController extends Controller
{
    public function about()
    {
        $profile = CompanyProfile::first();

        return view('company.about', compact('profile'));
    }

    public function contact()
    {
        $profile = CompanyProfile::first();

        return view('company.contact', compact('profile'));
    }
}

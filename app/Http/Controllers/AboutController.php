<?php

namespace App\Http\Controllers;

use App\Models\SiteProfile;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display the about page with site profile.
     */
    public function index()
    {
        $profile = SiteProfile::first();
        
        return view('about', compact('profile'));
    }
}

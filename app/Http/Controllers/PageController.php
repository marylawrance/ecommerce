<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Show the about us page.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Show the privacy policy page.
     */
    public function privacy()
    {
        return view('pages.privacy');
    }

    /**
     * Show the contact page (placeholder for future implementation).
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Show the terms of service page (placeholder for future implementation).
     */
    public function terms()
    {
        return view('pages.terms');
    }
}
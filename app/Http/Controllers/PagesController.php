<?php

namespace App\Http\Controllers;

/**
 * PagesController - Manages public pages and information pages
 * 
 * This controller handles display of public pages like About Developer,
 * privacy policy, and other informational content.
 * 
 * @author Hafeez Ali
 * @version 1.0.0
 */
class PagesController extends Controller
{
    /**
     * Display About Developer page
     * 
     * Shows information about the developer Hafeez Ali,
     * including contact information and project details.
     *
     * @return \Illuminate\View\View
     */
    public function aboutDeveloper()
    {
        return view('pages.about-developer');
    }
}

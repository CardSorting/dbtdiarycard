<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PlansController extends Controller
{
    /**
     * Display the plans page.
     *
     * @param  string|null  $type
     * @return \Illuminate\View\View
     */
    public function index(string $type = null)
    {
        // Validate type parameter, defaulting to 'all' if not provided or invalid
        $validTypes = ['client', 'therapist', 'organization', 'all'];
        $type = in_array($type, $validTypes) ? $type : 'all';
        
        return view('plans.index', compact('type'));
    }
}

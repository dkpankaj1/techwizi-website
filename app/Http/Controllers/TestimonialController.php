<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TestimonialController extends Controller
{
    /**
     * Display the testimonials page.
     */
    public function index(): View
    {
        return view('testimonials');
    }
}

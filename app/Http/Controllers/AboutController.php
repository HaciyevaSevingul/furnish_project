<?php

namespace App\Http\Controllers;

use App\Models\Team;         // Team modelini əlavə edin
use App\Models\Testimonial;  // Testimonial modelini əlavə edin

class AboutController extends Controller
{
    public function index()
    {
        // Bazadan məlumatları çəkirik
        $team = Team::all();
        $testimonials = Testimonial::all();

        // Məlumatları view-ə göndəririk
        return view('frontend.pages.about', compact('team', 'testimonials'));
    }
}
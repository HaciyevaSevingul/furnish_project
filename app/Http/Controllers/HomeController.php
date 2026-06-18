<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Post;
use App\Models\Testimonial; // Mütləq bu sətiri əlavə edin
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Məlumatları bazadan çəkirik
        $products = Product::latest()->take(3)->get();
        $popularProducts = Product::latest()->take(3)->get();
        $blogs = Post::latest()->take(3)->get();
        
        // Artıq bu hissə işləyəcək
        $testimonials = Testimonial::latest()->take(3)->get();
        
        // Məlumatları view-a ötürürük
        return view('frontend.pages.index', compact('products', 'popularProducts', 'blogs', 'testimonials'));
    } 
}
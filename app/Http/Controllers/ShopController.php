<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // BU SƏTİRİ MUTLƏQ ƏLAVƏ EDİN

class ShopController extends Controller
{
    public function index()
    {
        // Veritabanındakı bütün məhsulları çəkirik
        // $products = Product::all();
        $products = Product::paginate(10);
        return view('frontend.pages.shop', compact('products'));
    }
}
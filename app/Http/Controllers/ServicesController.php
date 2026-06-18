<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index()
    {
        // Əgər servisləri bazadan çəkməyəcəksinizsə, sadəcə view-nu qaytarırıq
        return view('frontend.pages.services');
    }
}
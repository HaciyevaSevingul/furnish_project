<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact; // Əgər modeliniz varsa

class ContactusController extends Controller
{
    public function create()
{
    // 'contact' yerinə 'contactus' yazırıq
    return view('frontend.pages.contactus');
}
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        // Məlumatı bazaya yazmaq (Contact modeli lazımdır)
        Contact::create($validated);

        return back()->with('success', 'Mesajınız göndərildi!');
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:newsletters,email',
        ]);

        Newsletter::create([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('newsletter_success', 'Uğurla abunə oldunuz!');
    }
}
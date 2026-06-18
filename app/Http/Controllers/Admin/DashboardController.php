<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $usersCount    = User::count();
        $productsCount = Product::count();
        $contactsCount = Contact::count();

        return view('admin.dashboard', compact('usersCount', 'productsCount', 'contactsCount'));
    }
}
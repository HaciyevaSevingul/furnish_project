<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // 1. Kontakt formasını göstərmək üçün
    public function create()
    {
    

    return view('frontend.pages.contact'); // Bu kod 'resources/views/contact.blade.php' faylını axtarır.
}

    // 2. Formadan gələn məlumatı bazaya yazmaq üçün
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
            
        ]);

        Contact::create($request->all());

        return redirect()->back()->with('success', 'Mesajınız uğurla göndərildi!');
    }

    // 3. Admin panelində mesajları siyahılamaq üçün
    public function index()
    {
        $contacts = Contact::latest()->get();
        return view('admin.contacts.index', compact('contacts'));
    }

    // 4. Admin panelindən mesaj silmək üçün
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->back()->with('success', 'Mesaj uğurla silindi!');
    }
}
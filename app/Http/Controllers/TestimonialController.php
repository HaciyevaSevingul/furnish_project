<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{
    // Testimonials siyahısını ana səhifə üçün göstərmək
    public function index() {
        $testimonials = Testimonial::all();
        return view('index', compact('testimonials'));
    }

    // Admin paneli üçün siyahı
    public function indexAdmin()
    {
        $testimonials = Testimonial::all();
        return view('admin.testimonial.index', compact('testimonials'));
    }

    // Formu göstərmək üçün
    public function create()
    {
        return view('admin.testimonial.create');
    }

    // Məlumatı bazaya göndərmək üçün
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'quote' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $filename = null;
        if ($request->file('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('frontend/images'), $filename);
        }

      Testimonial::create([
    'name' => $request->name,
    'position' => $request->position,
    'comment' => $request->quote, // 'quote' əvəzinə 'comment' yazırıq
    'image' => $filename,
]);

        return redirect()->back()->with('success', 'Testimonial uğurla əlavə edildi!');
    }

    // Silmə funksiyası
    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        
        if (file_exists(public_path('frontend/images/' . $testimonial->image))) {
            unlink(public_path('frontend/images/' . $testimonial->image));
        }
        
        $testimonial->delete();
        return redirect()->back()->with('success', 'Testimonial silindi!');
    }
}
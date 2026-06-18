<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // READ: Bütün kateqoriyaları siyahı şəklində göstərmək
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    // CREATE: Yeni kateqoriya yaratma forması
    public function create()
    {
        return view('admin.categories.create');
    }

    // CREATE (Yadda saxlama): Formdan gələn məlumatı bazaya yazmaq
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name|max:255',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name), // Avtomatik "yataq-otagi" edir
        ]);

        // 1. DÜZƏLDİ: admin. prefiksi əlavə olundu
        return redirect()->route('admin.categories.index')->with('success', 'Kateqoriya uğurla yaradıldı!');
    }

    // UPDATE: Redaktə etmə forması
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    // UPDATE (Yeniləmə): Dəyişiklikləri bazada qeyd etmək
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        // 2. DÜZƏLDİ: admin. prefiksi əlavə olundu
        return redirect()->route('admin.categories.index')->with('success', 'Kateqoriya yeniləndi!');
    }

    // DELETE: Kateqoriyanı silmək
    public function destroy(Category $category)
    {
        $category->delete();
        
        // 3. DÜZƏLDİ: admin. prefiksi əlavə olundu
        return redirect()->route('admin.categories.index')->with('success', 'Kateqoriya silindi!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
   public function index()
{
    $products = Product::latest()->get();

    return view('admin.products.index', compact('products'));
}

    public function create()
    {
        $categories = Category::all(); 
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', 
            'description' => 'nullable',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Məhsul uğurla əlavə edildi!');
    }

    public function show(Product $product) 
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product) 
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product) 
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|max:255',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'description' => 'nullable',
        ]);

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $data['is_featured'] = $request->has('is_featured') ? 1 : 0;
        
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Məhsul uğurla yeniləndi!');
    }

    public function destroy(Product $product) 
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Məhsul uğurla silindi!');
    }
}
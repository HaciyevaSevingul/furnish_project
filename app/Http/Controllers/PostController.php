<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    // 1. Siyahı (Index)
   public function index()
{
    $posts = \App\Models\Post::all(); // Bütün postları çəkir
    return view('admin.posts.index', compact('posts'));
}

    // 2. Yaratma Forması (Create)
    public function create()
    {
        return view('admin.posts.create');
    }

    // 3. Bazaya Yazma (Store)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_published' => 'boolean',
        ]);

        $data = $validated;
        $data['slug'] = Str::slug($request->title);
        $data['is_published'] = $request->has('is_published') ? 1 : 0;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Post uğurla yaradıldı!');
    }

    // 4. Redaktə Forması (Edit)
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    // 5. Yeniləmə (Update)
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $validated;
        $data['is_published'] = $request->has('is_published') ? 1 : 0;

        if ($request->hasFile('image')) {
            // Köhnə şəkli sil
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Post yeniləndi!');
    }

    // 6. Silmə (Destroy)
    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Post silindi!');
    }
}
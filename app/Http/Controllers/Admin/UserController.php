<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // 1. Siyahılama səhifəsi
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    // YENİ: 1.5 Yeni istifadəçi əlavə etmə forması (Səhifəni açır)
    public function create()
    {
        return view('admin.users.create');
    }

    // YENİ: 1.6 Məlumatları bazaya yazma mexanizmi (Yadda saxlayır)
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed', // 'password_confirmation' sahəsi ilə mütləq eyni olmalıdır
            'role'     => 'required|in:admin,user',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password, // Laravel 11-də Model daxilində avtomatik şifrələnir (hashed)
            'role'     => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Yeni istifadəçi uğurla əlavə edildi!');
    }

    // 2. Redaktə etmə forması
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // 3. Məlumatları yeniləmə mexanizmi
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,user',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'İstifadəçi uğurla yeniləndi!');
    }

    // 4. Silmə mexanizmi
    public function destroy(User $user)
    {
        // Admin səhvən öz profilini silməsin deyə yoxlama
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')->with('error', 'Öz hesabınızı silə bilməzsiniz!');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'İstifadəçi sistemdən silindi!');
    }
}
@extends('admin.layouts.app')

@section('title', 'Yeni İstifadəçi Əlavə Et')
@section('page-title', 'Yeni İstifadəçi')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Yeni İstifadəçi Yarat</h2>
    </div>
    
    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="form-group mb-3">
                <label for="name">Ad Soyad</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="email">Email Ünvanı</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="password">Şifrə</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="password_confirmation">Şifrənin Təkrarı</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
            </div>

            <div class="form-group mb-4">
                <label for="role">Sistem Rolu</label>
                <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required>
                    <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User (Müştəri)</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Yönetici)</option>
                </select>
                @error('role')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Yadda Saxla</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Ləğv Et</a>
            </div>
        </form>
    </div>
</div>
@endsection
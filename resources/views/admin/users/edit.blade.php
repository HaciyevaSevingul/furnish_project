@extends('admin.layouts.app')

@section('title', 'İstifadəçini Redaktə Et')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>İstifadəçini Redaktə Et: {{ $user->name }}</h2>
    </div>
    
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="name">Ad Soyad</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-4">
                <label for="role">Sistem Rolu (Səlahiyyət)</label>
                <select name="role" id="role" class="form-control @error('role') is-invalid @enderror" required>
                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User (Müştəri)</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin (Yönetici)</option>
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Yenilə</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Ləğv Et</a>
        </form>
    </div>
</div>
@endsection
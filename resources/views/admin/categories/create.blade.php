@extends('admin.layouts.app')
@section('content')
<div class="card">
    <div class="card-header">
        <h2>Yeni Kateqoriya Yarat</h2>
    </div>
    <div class="card-body" style="padding: 20px;">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Kateqoriya Adı</label>
                <input type="text" name="name" class="form-control" placeholder="Məsələn: Mebel" 
                       style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
            </div>
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px;">Yadda Saxla</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Ləğv et</a>
        </form>
    </div>
</div>
@endsection
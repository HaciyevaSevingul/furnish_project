@extends('admin.layouts.app')

@section('page-title', 'Yeni Testimonial')

@section('content')
<div class="container">
    <h2>Yeni Testimonial Əlavə Et</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('testimonial.store') }}" method="POST" enctype="multipart/form-data" style="background: #fff; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;">
        @csrf
        <div class="mb-3">
            <label class="form-label">Ad</label>
            <input type="text" name="name" class="form-control" required style="width: 100%; padding: 8px; border: 1px solid #ccc;">
        </div>
        <div class="mb-3">
            <label class="form-label">Vəzifə</label>
            <input type="text" name="position" class="form-control" required style="width: 100%; padding: 8px; border: 1px solid #ccc;">
        </div>
        <div class="mb-3">
            <label class="form-label">Rəy (Quote)</label>
            <textarea name="quote" class="form-control" required style="width: 100%; padding: 8px; border: 1px solid #ccc;"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Şəkil</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Yadda saxla</button>
        <a href="{{ route('admin.testimonial.index') }}" class="btn btn-secondary">Ləğv et</a>
    </form>
</div>
@endsection
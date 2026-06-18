@extends('admin.layouts.app')

@section('page-title', 'Yeni Post Yarat')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom">
        <h4 class="mb-0 text-primary">Yeni Məqalə Əlavə Et</h4>
    </div>
    
    <div class="card-body p-4">
        <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Başlıq</label>
                        <input type="text" name="title" class="form-control" placeholder="Məqalənin adını daxil edin" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Müəllif</label>
                        <input type="text" name="author" class="form-control" placeholder="Müəllifin adı" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Məzmun</label>
                <textarea name="content" class="form-control" rows="6" placeholder="Məqalənin əsas məzmunu..." required></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Şəkil</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Maksimum ölçü: 2MB</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="is_published" class="form-select">
                            <option value="1">Dərc olunub</option>
                            <option value="0">Qaralama</option>
                        </select>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary px-4">Ləğv et</a>
                <button type="submit" class="btn btn-primary px-4">Yadda saxla</button>
            </div>
        </form>
    </div>
</div>
@endsection
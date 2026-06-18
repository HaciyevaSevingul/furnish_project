@extends('admin.layouts.app') @section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Yeni Komanda Üzvü Əlavə Et</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.teams.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Ad</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Vəzifə</label>
                    <input type="text" name="position" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Açıqlama</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label>Şəkil</label>
                    <input type="file" name="image" class="form-control-file" required>
                </div>

                <button type="submit" class="btn btn-primary">Yadda Saxla</button>
                <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">Geri</a>
            </form>
        </div>
    </div>
</div>
@endsection
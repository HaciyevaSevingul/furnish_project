@extends('admin.layouts.app')

@section('page-title', 'Redaktə Et')

@section('content')
<div class="card">
    <div class="card-header"><h2>Postu Redaktə Et</h2></div>
    <div class="card-body">
        <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <div class="form-group">
                <label>Başlıq</label>
                <input type="text" name="title" value="{{ $post->title }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Müəllif</label>
                <input type="text" name="author" value="{{ $post->author }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Məzmun</label>
                <textarea name="content" class="form-control" required>{{ $post->content }}</textarea>
            </div>

            <div class="form-group">
                <label>Mövcud Şəkil</label><br>
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" width="100" style="margin-bottom:10px;"><br>
                @endif
                <input type="file" name="image" class="form-control">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="is_published" class="form-control">
                    <option value="1" {{ $post->is_published ? 'selected' : '' }}>Dərc olunub</option>
                    <option value="0" {{ !$post->is_published ? 'selected' : '' }}>Qaralama</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Yenilə</button>
        </form>
    </div>
</div>
@endsection
@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Üzvü Redaktə Et</h1>

    <form action="{{ route('admin.teams.update', $team->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <div class="form-group">
            <label>Ad</label>
            <input type="text" name="name" class="form-control" value="{{ $team->name }}" required>
        </div>

        <div class="form-group">
            <label>Vəzifə</label>
            <input type="text" name="position" class="form-control" value="{{ $team->position }}" required>
        </div>

        <div class="form-group">
            <label>Cari Şəkil</label><br>
            <img src="{{ asset('storage/' . $team->image) }}" width="100" class="mb-2">
            <input type="file" name="image" class="form-control-file">
        </div>

        <button type="submit" class="btn btn-success">Yenilə</button>
    </form>
</div>
@endsection
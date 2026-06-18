@extends('admin.layouts.app') 

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Komanda Siyahısı</h1>
        <a href="{{ route('admin.teams.create') }}" class="btn btn-primary">Yeni Üzv Əlavə Et</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Şəkil</th>
                            <th>Ad</th>
                            <th>Vəzifə</th>
                            <th>Əməliyyatlar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teams as $team)
                        <tr>
                            <td>{{ $team->id }}</td>
                            <td>
                                <img src="{{ asset('images/' . $team->image) }}" width="60" alt="Team Image">
                            </td>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->position }}</td>
                            <td>
                                <a href="{{ route('admin.teams.edit', $team->id) }}" class="btn btn-sm btn-warning">Düzəlt</a>
                                
                                <form action="{{ route('admin.teams.destroy', $team->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Silməyə əminsiniz?')">Sil</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
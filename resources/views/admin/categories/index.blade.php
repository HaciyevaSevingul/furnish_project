@extends('admin.layouts.app')

@section('title', 'Kateqoriyalar')
@section('page-title', 'Bütün Kateqoriyalar')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Kateqoriyalar Siyahısı</h2>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Yeni Kateqoriya</a>
    </div>
    
    <div class="card-body">
        <table class="table"> 
            <thead>
                <tr>
                    <th>Category Name</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                        
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Silməyə əminsiniz?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@extends('admin.layouts.app')

@section('page-title', 'Testimoniallar')

@section('content')
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2>Testimonial Siyahısı</h2>
        <a href="{{ route('testimonial.create') }}" class="btn btn-primary">Yeni Əlavə Et</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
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
            @foreach($testimonials as $testimonial)
            <tr>
                <td>{{ $testimonial->id }}</td>
                <td>
                    <img src="{{ asset('frontend/images/'.$testimonial->image) }}" width="50" alt="img">
                </td>
                <td>{{ $testimonial->name }}</td>
                <td>{{ $testimonial->position }}</td>
                <td>
                    <form action="{{ route('testimonial.destroy', $testimonial->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Silməyə əminsiniz?')">Sil</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
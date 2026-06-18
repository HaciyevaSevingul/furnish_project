@extends('admin.layouts.app')

@section('page-title', 'Posts Management')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h4 class="mb-0">Bütün Yazılar</h4>
        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm">+ Yeni Post Yarat</a>
    </div>
    <div class="card-body">
        <div class="table-responsive"> <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Şəkil</th>
                        <th>Başlıq</th>
                        <th>Müəllif</th>
                        <th>Status</th>
                        <th>Əməliyyatlar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                    <tr>
                        <td>
                            @if($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" width="60" class="rounded shadow-sm">
                            @else
                                <span class="text-muted">Yoxdur</span>
                            @endif
                        </td>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->author }}</td>
                        <td>
                            <span class="badge {{ $post->is_published ? 'bg-success' : 'bg-warning' }}">
                                {{ $post->is_published ? 'Dərc olunub' : 'Qaralama' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-sm btn-outline-secondary">Redaktə</a>
                            <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Silmək istədiyinizə əminsiniz?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Sil</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">Hələ heç bir post yaradılmayıb.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
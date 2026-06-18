@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <h2>Bizimlə Əlaqə</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('contactus.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Adınız</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mesajınız</label>
            <textarea name="message" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Göndər</button>
    </form>
</div>
@endsection
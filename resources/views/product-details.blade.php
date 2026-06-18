<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->title }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded shadow" alt="{{ $product->title }}">
        </div>
        <div class="col-md-6">
            <h1>{{ $product->title }}</h1>
            <h3 class="text-primary">{{ $product->price }} AZN</h3>
            <p class="mt-4">{{ $product->description }}</p>
            
            <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Geri qayıt</a>
        </div>
    </div>
</div>

</body>
</html>
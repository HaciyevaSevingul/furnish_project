<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>Furnish - Ana Səhifə</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h1 class="mb-4">Məhsullarımız</h1>
    <div class="row">
        @foreach($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->title }}">
                    @endif
                    
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->title }}</h5>
                        <p class="card-text">{{ $product->price }} AZN</p>
                        
                        <a href="{{ route('product.details', $product->id) }}" class="btn btn-primary">Ətraflı</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
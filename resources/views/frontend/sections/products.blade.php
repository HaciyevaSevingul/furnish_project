<div class="product-section">
    <div class="container">
        <div class="row">

            <div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
                <h2 class="mb-4 section-title">Crafted with excellent material.</h2>
                <p class="mb-4">Donec vitae odio quis nisl dapibus malesuada. Nullam ac aliquet velit.</p>
                <p><a href="{{ route('shop') }}" class="btn">Explore</a></p>
            </div>

            @foreach($products as $product)
            <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                <a class="product-item" href="#">
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid product-thumbnail">
                    
                    <h3 class="product-title">{{ $product->name }}</h3>
                    <strong class="product-price">${{ number_format($product->price, 2) }}</strong>

                    <span class="icon-cross">
                        <img src="{{ asset('frontend/images/cross.svg') }}" class="img-fluid">
                    </span>
                </a>
            </div>
            @endforeach

        </div>
    </div>
</div>
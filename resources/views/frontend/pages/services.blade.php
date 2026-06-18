@extends('layouts.frontend')

@section('title', 'Furniture - services page')

@section('content')
<div class="why-choose-section">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-6">
                <h2 class="section-title">Why Choose Us</h2>
                <p>We pride ourselves on delivering not just beatiful furniture,but an exception end-to-ebd service experience.We ensure every slep,from selection to delivery and support,is seamless and tailored to your satisfaction.</p>
                <div class="row my-5">
                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('frontend/images/truck.png') }}" alt="Image" class="img-fluid" style="width: 50px; height: 50px;">
                            </div>
                            <h3>Fast &amp; Free Shipping</h3>
                            <p>Enjoy complimentary delivery on all orders,managed with the utmost care.</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('frontend/images/bag.png') }}" alt="Image" class="img-fluid" style="width: 50px; height: 50px;">
                            </div>
                            <h3>Easy to Shop</h3>
                            <p>Our intuitive online platform makes exploring and selecting your ideal pieces effortless.</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('frontend/images/support.png') }}" alt="Image" class="img-fluid" style="width: 50px; height: 50px;">
                            </div>
                            <h3>24/7 Support</h3>
                            <p>Our dedicated ,knowledgeable customer support team is available around the clock.</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-6">
                        
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="img-wrap">
                    <img src="{{ asset('frontend/images/why-choose-us-img.png') }}" alt="Image" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.frontend')

@section('title', 'Furniture - About page')

@section('content')
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>About Us</h1>
                    <p class="mb-4">We believe in crafting spaces that tell your unique story.</p>
                    <a href="{{ route('shop') }}" class="btn btn-secondary me-2">Shop Now</a></a><a href="{{ route('services') }}" class="btn btn-white-outline">Explore</a>
                </div>
            </div>
            <div class="col-lg-7">
        <div class="col-lg-7">
    <img src="{{ asset('frontend/images/my-photo.jpg') }}" class="img-fluid" alt="About Image">
</div>
            </div>
        </div>
    </div>
</div>
</div>
<div class="why-choose-section">
    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Why Choose Us</h2>
                <p>Explore our features for a superior experience.We are committed to providing premium quality materials,an exclusive design,highly professional team,and a seamless shopping experience with on-time delivery.</p>
                <div class="row my-5">
                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon"><img src="{{ asset('frontend/images/truck.png') }}" class="imf-fluid" style="width: 70px; height: 70px;"></div>

                            <h3>Fast &amp; Free Shipping</h3>
                        </div>
                    </div>
                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon"><img src="{{ asset('frontend/images/bag.png') }}" class="imf-fluid" style="width: 70px; height: 70px;"></div>

                            <h3>Easy to Shop</h3>
                        </div>
                    </div>
                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon"><img src="{{ asset('frontend/images/support.png') }}" class="imf-fluid" style="width: 70px; height: 70px;"></div>

                            <h3>24/7 Support</h3>
                        </div>
                    </div>
                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon"><img src="{{ asset('frontend/images/return.png') }}" class="imf-fluid" style="width: 70px; height: 70px;"></div>

                            <h3>Hassle Free Returns</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="img-wrap">
                    <img src="{{ asset('frontend/images/why-choose-us-img.png') }}" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-5 mx-auto text-center">
                <h2 class="section-title">Our Team</h2>
            </div>
        </div>
        <div class="row">
            @foreach ($team as $member)
            <div class="col-12 col-md-6 col-lg-3 mb-5 mb-md-0">
                <img src="{{ asset('images/' . $member->image) }}" class="img-fluid mb-5">
                <h3><span>{{ $member->name }}</span></h3>
                <span class="d-block position mb-4">{{ $member->position }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="testimonial-section before-footer-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 mx-auto text-center">
                <h2 class="section-title">Testimonials</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="testimonial-slider-wrap text-center">
                    <div id="testimonial-nav">
                        <span class="prev" data-controls="prev"><span class="fa fa-chevron-left"></span></span>
                        <span class="next" data-controls="next"><span class="fa fa-chevron-right"></span></span>
                    </div>
                    <div class="testimonial-slider">
                        @foreach ($testimonials as $item)
                        <div class="item">
                            <div class="row justify-content-center">
                                <div class="col-lg-8 mx-auto">
                                    <div class="testimonial-block text-center">
                                        <blockquote>
                                            <p>&ldquo;{{ $item->comment }}&rdquo;</p>
                                        </blockquote>
                                        <div class="author-info">
                                            <div class="author-pic">
                                                
                                                <img src="{{ asset('frontend/images/' . $item->image) }}" class="img-fluid">
                                                <h3 class="font-weight-bold">{{ $item->name }}</h3>
                                                <span class="position d-block mb-3">{{ $item->position }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
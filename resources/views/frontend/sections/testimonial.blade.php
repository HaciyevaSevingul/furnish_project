<div class="testimonial-section">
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
    @foreach($testimonials as $testimonial)
    <div class="item">
        <div class="row justify-content-center">
            <div class="col-lg-8 mx-auto">
                <div class="testimonial-block text-center ">
                    <blockquote class="mb-5">
                        <p>{{ $testimonial->quote }}</p>
                    </blockquote>

                    <div class="author-info">
                        <div class="author-pic">
                            <!-- Şəkil yolu frontend/images/ qovluğuna uyğunlaşdırıldı -->
                            <img src="{{ asset('frontend/images/' . $testimonial->image) }}" alt="{{ $testimonial->name }}" class="img-fluid">
                        </div>
                        <h3 class="font-weight-bold">{{ $testimonial->name }}</h3>
                        <span class="position d-block mb-3">{{ $testimonial->position }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
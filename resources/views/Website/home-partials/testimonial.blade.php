@if (count($testimonials) > 0)



        <!-- Testimonials -->
    <section class="section-testi py-5 style-two">
        <div class="auto-container">
            <div class="section_heading text-center">
                    @foreach ($sections->where('key' ,'testimonial' ) as $section)
                        <h2 class="section_heading_title_big mb_20 c_light">{{$section->name}}</h2>
                    @endforeach
            </div>
        </div>
        <div class="auto-container">
            <div class="swiper-container two-item-carousel slider-visible">
                <div class="swiper-wrapper">
                    <!-- Slide Item -->
                     @foreach ($testimonials as $testimonial)
                        <div class="swiper-slide">
                            <div class="testimonial-1-block alt">
                                <div class="testimonial-1-quote-icon"><i class="icon-25"></i></div>
                                <p class="testimonial-1-review-desc"> {{ $testimonial->content }} </p>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
            <div class="nav-style-one">
                <div class="banner-slider-control slider-button-prev"><span><i class="icon-4"></i>@lang('pagination.previous')</span></div>
                <div class="banner-slider-control slider-button-next"><span>@lang('pagination.next')<i class="icon-3"></i></span> </div>
            </div>
        </div>
    </section>
@endif
<!-- Testimonials -->

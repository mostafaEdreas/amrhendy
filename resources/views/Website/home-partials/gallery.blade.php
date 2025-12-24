    <!--===============Gallery==============-->
    {{-- <div class="case-study">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="case-study-content">
                    @foreach ($galleryTitle as $title)
                        <div class="section-title">
                            <h3 class="wow fadeInUp">{{ $title->title }}</h3>
                            <h2 data-cursor="-opaque">{{ $title->title1 }} </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">
                                {!! $title->text !!}
                            </p>
                        </div>
                    @endforeach
                    <div class="case-study-btn wow fadeInUp" data-wow-delay="0.4s">
                        <a href="{{ LaravelLocalization::localizeUrl('galleryImages') }}" class="btn-default">
                            {{ trans('home.more') }} </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="row gallery-items page-gallery-box">
                    @foreach ($galleryImages as $gallery)
                    <div class="col-lg-4 col-6">
                        <!-- Image Gallery start -->
                        <div class="photo-gallery wow fadeInUp">
                            <a href="{{$gallery->img}}" data-fancybox="gallery" data-cursor-text="View">
                                <figure class="image-anime">
                                    <img src="{{$gallery->img}}" alt="img">
                                </figure>
                            </a>
                        </div>
                        <!-- Image Gallery end -->
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div> --}}
    <div class="test-gallery-serv mt-50 mb-50">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <div class="g-serv-img">
                        <div class="tp-testimonial-3-slider-wrap">
                            <div class="swiper-container tp-testimonial-3-active">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <img src="assets/img/home-01/project/project-1.jpg" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/home-01/project/project-1.jpg" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="assets/img/home-01/project/project-1.jpg" alt="">
                                    </div>
                                </div>
                                <!--<div class="swiper-button-next"></div>-->
                                <!--<div class="swiper-button-prev"></div>-->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="tp-testimonial-title-box mb-45">
                        <span class="tp-section-subtitle mb-10">Our Gallery</span>
                        <h4 class="tp-section-title tp_reveal_anim font-40">Full-service Architecture Designs.</h4>
                        <p>We provide a diverse range of specialized services and activities within the realm of
                            construction, encompassing everything from foundational construction work to intricate
                            architectural finishing, ultimately culminating in comprehensive turnkey project deliveries.
                            We take great pride in our exceptional team of interior and exterior design experts, all of
                            whom adhere to the highest architectural design standards and stay attuned to the latest
                            trends in contemporary decor.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===============Gallery==============-->

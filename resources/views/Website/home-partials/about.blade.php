<section class="about py-5" id="about">

    <div class="container py-5">
        <div class="row g-5 position-relative z-3">
            <!-- Logo / Image -->
            <div class="col-lg-7 d-flex position-relative" data-aos="fade-right" data-aos-delay="200"
                data-aos-duration="1000">
                <div class="img-one">
                    <img src="{{ $about->image_path }}" alt="{{ $about->alt_image }}"
                        class="rounded-4 object-fit-cover" />
                </div>
            </div>

            <!-- Text Content -->
            <div class="col-lg-5" data-aos="fade-left" data-aos-delay="400" data-aos-duration="1000">
                <div class="header-section" data-aos="fade-up" data-aos-delay="600">
                    <h2>{{ $about->title }}</h2>
                    <h3>{{ $about->title2 }}</h3>
                </div>

                <p class="lh-lg" data-aos="fade-up" data-aos-delay="700">
                    {!! \Illuminate\Support\Str::limit($about->short_desc, 100) !!}
                </p>



                <div class="mt-5" data-aos="zoom-in" data-aos-delay="900">
                    <a href="{{ Path::AppUrl('about-us') }}" class="btn-send">
                        <span class="btn-content">
                            <span class="btn-icon">
                                <i class="fa-solid fa-arrow-right"></i>
                            </span>
                            <span class="btn-text" data-text="Learn More"> @lang('website.read_more') </span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>



<!--==========================About==========================-->

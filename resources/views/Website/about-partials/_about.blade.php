<section class="about py-5">
    <div class="container py-5">
        <div class="row g-5 position-relative z-3 align-items-center">
            <!-- Logo / Image -->
            <div class="col-lg-7 d-flex position-relative" data-aos="fade-right" data-aos-delay="200"
                data-aos-duration="1000">
                <div class="img-one">
                    <img src="{{ $about->image_path }}" alt="{{ $about->title }}"
                        class="rounded-4 object-fit-cover w-100" />
                </div>
            </div>

            <!-- Text Content -->
            <div class="col-lg-5" data-aos="fade-left" data-aos-delay="400" data-aos-duration="1000">
                <div class="header-section" data-aos="fade-up" data-aos-delay="600">
                    <h2>{{ $about->title }}</h2>
                    <h3>{{ $about->title2 }}</h3>
                </div>

                <p class="lh-lg" data-aos="fade-up" data-aos-delay="700">
                    {!! $about->text !!}
                </p>

            </div>
        </div>
    </div>
</section>

@foreach ($aboutStrucs as $key => $struc)
    @if (!($key % 2))
        <section class="vision py-5">
            <div class="container py-5">
                <div class="row g-5 position-relative z-3 align-items-center flex-row-reverse">
                    <!-- Image -->
                    <div class="col-lg-7 d-flex position-relative" data-aos="fade-left" data-aos-delay="200"
                        data-aos-duration="1000">
                        <div class="img-one">
                            <img src="{{ $struc->icon_path }}" alt="Our Vision"
                                class="rounded-4 object-fit-cover w-100" />
                        </div>
                    </div>

                    <!-- Text Content -->
                    <div class="col-lg-5" data-aos="fade-right" data-aos-delay="400" data-aos-duration="1000">
                        <div class="header-section" data-aos="fade-up" data-aos-delay="600">
                            <h2>{{ $struc->name }}</h2>
                            {{-- <h3>Designing the Future of Interior Excellence</h3> --}}
                        </div>

                        <p class="lh-lg" data-aos="fade-up" data-aos-delay="700">
                            {!! $struc->long_desc !!}
                        </p>


                    </div>
                </div>
            </div>
        </section>
    @else
        <section class="mission py-5">
            <div class="container py-5">
                <div class="row g-5 position-relative z-3 align-items-center">
                    <!-- Image -->
                    <div class="col-lg-7 d-flex position-relative" data-aos="fade-right" data-aos-delay="200"
                        data-aos-duration="1000">
                        <div class="img-one">
                            <img src="{{ $struc->icon_path }}" alt="Our Mission"
                                class="rounded-4 object-fit-cover w-100" />
                        </div>
                    </div>

                    <!-- Text Content -->
                    <div class="col-lg-5" data-aos="fade-left" data-aos-delay="400" data-aos-duration="1000">
                        <div class="header-section" data-aos="fade-up" data-aos-delay="600">
                            <h2>{{ $struc->name }}</h2>
                            {{-- <h3>Turning Dreams into Design Reality</h3> --}}
                        </div>

                        <p class="lh-lg" data-aos="fade-up" data-aos-delay="700">
                            {!! $struc->long_desc !!}
                        </p>


                    </div>
                </div>
            </div>
        </section>
    @endif
@endforeach

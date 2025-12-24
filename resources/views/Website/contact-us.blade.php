<x-website.layout>
    <!-- start banner -->

    <!-- end banner -->
    <!-- end banner -->

    <!-- contact-form-section -->


    <!--
##################################################
#                   Contact Us                   #
##################################################
-->
    <div
        style="
        background: url({{ Path::FrontImage('contact/contact.png') }}) center/cover
          no-repeat;
        background-attachment: fixed;
      ">
          @foreach ($sections->where('key', 'contact')->take(1) as $section)
        <section class="hero-pages position-relative d-flex align-items-center" style="height: 60vh; position: relative">
            <div class="overlay"></div>
            <div class="container text-center text-white hero-content z-3">
                <h1 class="display-3 fw-bold mb-4 wow fadeInDown" data-wow-delay="0.3s">
                    {{ $section->name }}
                </h1>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb d-flex justify-content-center gap-2 align-items-center text-white wow fadeInUp"
                        data-wow-delay="0.7s">
                        <li class="breadcrumb-item fs-4">
                            <a class="text-white-50 text-decoration-none"
                                href="{{ Path::AppUrl('/') }}">@lang('website.home')</a>
                        </li>
                        <li class="fs-4">/</li>
                        <li class="breadcrumb-item fw-bold active fs-4 text-white" aria-current="page">
                            {{ $section->name }}
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    @endforeach
        <section class="contact-section py-5 position-relative">
            <div class="contact-bg-overlay"></div>

            <div class="container py-5 position-relative z-2" data-aos="fade-up" data-aos-delay="100">
                <div class="row align-items-stretch shadow-lg rounded-4 overflow-hidden mt-5">
                    <!-- Left: Contact Form -->
                    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1000">
                        <div
                            class="contact-form-wrapper h-100 d-flex flex-column justify-content-center p-lg-5 p-4 rounded-start-4">
                            <div class="header-section mb-4">
                                <h2 class="fw-bold text-white mb-3">@lang('website.Contact us')</h2>
                            </div>
                            <x-website.partials.contact-form />
                        </div>
                    </div>

                    <!-- Right: Contact Info -->
                    <div class="col-lg-6 contact-info p-lg-5 p-4 text-center text-white d-flex flex-column justify-content-center"
                        data-aos="fade-left" data-aos-delay="300" data-aos-duration="1000">
                        <div class="contact-info-content">
                            <div class="contact-item mb-4" data-aos="fade-up" data-aos-delay="100">
                                <div class="icon-circle mx-auto mb-3">
                                    <i class="fa-solid fa-phone fa-lg"></i>
                                </div>
                                <h5 class="fw-bold mb-1">@lang('website.phone')</h5>
                                @foreach ($phones->where('type', 'phone')->take(1) as $phone)
                                    <a href="tel:{{ $phone->code . $phone->phone }}" target="_blank"
                                        class="text-decoration-none text-white">
                                        {{ $phone->phone }}
                                    </a>
                                @endforeach

                            </div>

                            <div class="contact-item mb-4" data-aos="fade-up" data-aos-delay="200">
                                <div class="icon-circle mx-auto mb-3">
                                    <i class="fa-solid fa-envelope fa-lg"></i>
                                </div>
                                <h5 class="fw-bold mb-1">@lang('website.email')</h5>
                                <a href="mailto:{{ config('settings.site_email') }}" target="_blank"
                                    class="text-decoration-none text-white">
                                    {{ config('settings.site_email') }}
                                </a>
                            </div>

                            <div class="contact-item" data-aos="fade-up" data-aos-delay="300">
                                <div class="icon-circle mx-auto mb-3">
                                    <i class="fa-solid fa-location-dot fa-lg"></i>
                                </div>
                                <h5 class="fw-bold mb-1">@lang('website.location')</h5>
                                <a href="{{ $site_addresses->first()?->map_link }}" target="_blank"
                                    class="mb-0">{{ $site_addresses->first()?->address }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5">
                <div class="map-wrapper position-relative overflow-hidden wow fadeInUp" data-wow-delay="1.4s"
                    style="height: 600px !important">
                    <iframe src="{{ $site_addresses->first()?->map_url }}" width="100%" height="100%"
                        loading="lazy"></iframe>
                    <div class="map-overlay">
                        <div class="pin">
                            <i class="fa fa-map-pin"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

</x-website.layout>

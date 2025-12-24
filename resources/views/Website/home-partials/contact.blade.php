<section class="contact-section py-5"
    style="
        background: url({{ asset('assets/website/images/contact/contact.png') }}) center/cover
          no-repeat;
        background-attachment: fixed;
      "
    id="contact">
    <!-- Contact Info Boxes -->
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
                    <x-website.partials.contact-form  />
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
                            <a href="tel:{{ $phone->code . $phone->phone }}" target="_blank" class="text-decoration-none text-white">
                                {{ $phone->phone }}
                            </a>
                        @endforeach

                    </div>

                    <div class="contact-item mb-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="icon-circle mx-auto mb-3">
                            <i class="fa-solid fa-envelope fa-lg"></i>
                        </div>
                        <h5 class="fw-bold mb-1">@lang('website.email')</h5>
                        <a href="mailto:{{ config('settings.site_email') }}" target="_blank" class="text-decoration-none text-white">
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

</section>

<footer id="footer" class="shadow contact-section py-5"
    style="
        background: url({{ Path::FrontImage('contact/contact.png') }}) center/cover
          no-repeat;
        background-attachment: fixed;
      ">


    <div class="contact-bg-overlay"></div>
    <div class="container pt-5 pb-3">
        <div class="row g-4">
            <!-- Logo & About -->
            <div class="col-lg-4 col-md-6">
                <img src="{{ config('configrations.site_logo') }}" alt="Interior Design Logo" width="150"
                    class="footer-logo" />
                <p class="lh-lg second-color mt-2">
                    {{ config('settings.site_about_app') }}
                </p>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-3 main-color fs-6">@lang('website.quick_links')</h5>
                <ul class="list-unstyled footer-links d-grid gap-3">
                    @foreach ($menus as $footerMenu)
                        <li>
                            <a href="{{ $footerMenu->link }}">{{ $footerMenu->name }}</a>
                        </li>
                    @endforeach

                </ul>
            </div>

            <!-- Services -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-3 main-color fs-6">@lang('website.products')</h5>
                <ul class="list-unstyled footer-links d-grid gap-3">
                    @foreach ($footerProducts->take(6) as $footerService)
                        <li>
                            <a href="{{ $footerService->link }}">{{ $footerService->name }}</a>
                        </li>
                    @endforeach

                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-3 main-color fs-6">@lang('website.Contact us')</h5>
                <ul class="list-unstyled contact-links d-grid gap-3">
                    <li>
                        <a href="{{ $site_addresses->first()?->map_link }}" target="_blank">
                            <i class="fas fa-map-marker-alt ms-2"></i>
                            {{ $site_addresses->first()?->address }}
                        </a>
                    </li>
                    <li>
                        @foreach ($phones->where('type', 'phone')->take(1) as $phone)
                            <a href="tel:{{ $phone->code . $phone->phone }}" target="_blank">
                                <i class="fas fa-phone ms-2"></i>
                                <span dir="ltr">{{ $phone->phone }}</span>
                            </a>
                        @endforeach
                    </li>
                    <li>
                        @foreach ($phones->where('type', 'phone')->take(1) as $phone)
                            <a href="https://wa.me/{{ $phone->whatsApp }}" target="_blank">
                                <i class="fab fa-whatsapp ms-2"></i>
                                <span dir="ltr">+/{{ $phone->phone }}</span>
                            </a>
                        @endforeach
                    </li>
                    <li>
                        <a href="mailto:{{ config('settings.site_email') }}" target="_blank">
                            <i class="fas fa-envelope ms-2"></i>
                            {{ config('settings.site_email') }}
                        </a>
                    </li>
                </ul>
                <div class="footer-social d-flex align-items-center gap-2 mt-3 position-relative z-3">
                    <a href="{{ $socialMediaLinks['linkedin'] }}" target="_blank" class="social">
                        <img src="{{ Path::FrontImage('social-icon/linkedin.png') }}" alt="" width="35"
                            height="35" />
                    </a>
                    <a href="{{ $socialMediaLinks['facebook'] }}" target="_blank" class="social">
                        <img src="{{ Path::FrontImage('social-icon/facebook.png') }}" alt="" width="35"
                            height="35" />
                    </a>
                    <a href="{{ $socialMediaLinks['instagram'] }}" target="_blank" class="social">
                        <img src="{{ Path::FrontImage('social-icon/instagram.png') }}" alt="" width="35"
                            height="35" />
                    </a>
                </div>
            </div>
        </div>

        <hr class="border-secondary mt-5" />

        <div class="copyright text-center py-2">
            <p class="mb-0">
                &copy; All Rights Reserved
                <strong class="second-color">Amr Hendy</strong>
                | Designed & Developed by
                <a href="#" class="fw-bold ms-1 text-white text-decoration-none">
                    Be Group
                </a>
            </p>
        </div>
    </div>


</footer>

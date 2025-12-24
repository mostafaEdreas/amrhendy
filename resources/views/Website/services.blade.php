<x-website.layout>

    <!-- start banner -->
    @foreach ($sections as $section)
        @if ($section->key == 'services')
            @include('Website.partials._banner', ['banner' => $section])
        @endif
    @endforeach
    <!-- end banner -->

    <!--==========================Services==========================-->
    @if ($services->isNotEmpty())
 <!-- Services -->
        <section class="service-page-section pt_150 gray-bg">
            <div class="auto-container">
                <div class="inner-container">
                    <div class="row clearfix">
                        @foreach ($services as $service)
                            <div class="col-lg-3 col-md-6 col-sm-12 service-block">
                            <div class="service-1-block text-center wow fadeInLeft" data-wow-delay=".2s"
                                data-wow-duration=".8s">
                                <div class="service-1-image hvr-img-zoom-1">
                                    <img src="{{ $service->image_path }}" alt="{{ $service->name }}">
                                </div>
                                <div class="service-1-link">
                                    <a class="service-1-link-btn hvr-zoom-1 hvr-zoom-1-primary"
                                        href="{{ $service->link }}">
                                        <i class="icon-9"></i>
                                    </a>
                                </div>
                                <h4 class="service-1-title">{{ $service->name }}</h4>
                                <div class="service-1-block-overlay text-center">
                                    <div class="service-1-link"><a
                                            class="service-1-link-btn hvr-zoom-1 hvr-zoom-1-primary"
                                            href="{{ __('website.read_more') }}"><i class="icon-3"></i></a></div>
                                    <h4 class="service-1-title">{{ $service->name }}</h4>
                                    <p class="service-1-text">
                                        {{ \Illuminate\Support\Str::limit($service->short_desc, 100) }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                    </div>
                </div>
            </div>
        </section>
    @endif

    
      <section class="pt_150 gray-bg p_relative">
        <div class="auto-container">
          <div class="row">
            <div class="col-lg-6 p_relative">
              <div class="section_heading mb_60">
                <h2 class="section_heading_title_big mb_20">Contact With Us</h2>
              </div>
           <x-website.partials.contact-form :services="$services" />
            </div>
            <div class="col-lg-6">
              <div class="map">
                <iframe
                  src="{{ $site_addresses->first()?->map_url }}"
                  width="100%"
                  height="550"
                  style="border: 0"
                  allowfullscreen=""
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
              </div>
            </div>
          </div>
        </div>
      </section>
    <!-- end Services Section-->


</x-website.layout>

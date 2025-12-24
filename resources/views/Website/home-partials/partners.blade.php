
    
    <section class="Partner-1-section section-padding">
        <div class="auto-container">
            <div class="section_heading text-center mb_60">
                <h2 class="section_heading_title_big">  {{$sections->firstWhere('key', 'partners')->title ?? __('website.our_suppliers')}}</h2>
            </div>
            <div class="swiper-container partners-item-carousel">
                <div class="swiper-wrapper">
                     @foreach ($partners as $partner)
                      <div class="swiper-slide">
                          <div class="partner-1-block mb_30">
                              <div class="partner-1-thumb">
                                  <img src="{{ $partner->logo_path}}" alt="">
                              </div>
                          </div>
                      </div>
                    @endforeach

                 
                </div>
                <div class="mt_40"></div>
                <div class="swiper-pagination"></div>
            </div>
            <div class="link-btn text-center mt_30 mb_30"><a href="service.html" class="btn-1">More Product
                    <span></span></a></div>

        </div>
    </section>
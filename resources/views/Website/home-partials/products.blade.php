
<section class="services-section py-5 bg-section" id="services">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5" data-aos="fade-up">
            <div class="header-section">
                @foreach ($sections->where('key', 'products')->take(1) as $section)
                    <h2>{{ $section->title }}</h2>
                    <p>
                        {{ $section->second_title }}
                    </p>
                @endforeach

            </div>
            <a href="{{ Path::AppUrl('products') }}" class="btn-send d-md-block d-none" data-aos="zoom-in"
                data-aos-delay="200">
                <span class="btn-content">
                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    <span class="btn-text" data-text="View All"> @lang('website.more_products')</span>
                </span>
            </a>
        </div>

        <div class="swiper Swiper-products">
            <div class="swiper-wrapper">
                @foreach ($products as $product)
                    <div class="swiper-slide">
                        <a href="{{ $product->link }}">
                            <img src="{{ $product->image_path }}" alt="{{ $product->name }}" />
                            <div class="text-box">
                                <h2>{{ $product->name }}</h2>
                            </div>
                        </a>

                    </div>
                @endforeach

            </div>


            <div class="swiper-pagination"></div>

        </div>

    </div>


</section>
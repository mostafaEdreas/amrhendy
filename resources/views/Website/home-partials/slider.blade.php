@if ($sliders->isNotEmpty())
    <div class="hero d-md-block d-none" id="heroDesktop">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">

                @foreach ($sliders as $key => $item)
                    <!-- Slide {{ $key + 1 }} -->
                    <div class="swiper-slide">
                        <img src="{{ $item->image_path }}" alt="Healthy Eating for Diabetes" />
                        <div class="text-box">
                            <h2>{{ $item->title }}</h2>
                        </div>
                    </div>
                @endforeach

            </div>


            <div class="swiper-pagination"></div>

        </div>
 

    </div>
    <div class="hero-mobile d-md-none d-block" id="heroMobile">
        <div class="swiper mySwiper-mobile">
            <div class="swiper-wrapper">
                @foreach ($sliders as $key => $item)
                    <!-- Slide {{ $key + 1 }} -->
                    <div class="swiper-slide">
                        <img src="{{ $item->image_path }}" alt="{{ $item->title }}" />
                        <div class="text-box">
                            <h2>{{ $item->title }}</h2>
                        </div>
                    </div>
                @endforeach

            </div>


            <div class="swiper-pagination"></div>

        </div>
        <script>
            const swiper = new Swiper(".mySwiper-mobile", {
                loop: true,
                slidesPerView: 1,
                autoplay: {
                    delay: 3000
                },
                navigation: false,
                speed: 1500,
                effect: "slide",
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true
                },
            });
        </script>
    </div>
@endif

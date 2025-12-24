<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <x-website.partials._head />
</head>

<body>
      {{-- loader start --}}
      <x-website.partials._preloader />
      {{-- end loader --}}
      <x-website.partials._header />
       {{ $slot }}
    <!-- start Page Content -->
   
    <!-- end Page Content -->
   
    <!-- social media -->
        <x-website.partials._footer />

    <x-website.partials.social-media />
    <!-- javascript libraries -->
    <x-website.partials._script />

    {{-- Google Tag Manager (noscript) --}}
    @if (config('settings.google_tag_manager_id'))
        <noscript><iframe
                src="https://www.googletagmanager.com/ns.html?id={{ config('settings.google_tag_manager_id') }}"
                height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    {{-- End Google Tag Manager (noscript) --}}
<script>
          AOS.init({
        duration: 1000,
        easing: "ease-in-out",
      });
</script>
       <script>
            window.swiper = new Swiper(".mySwiper", {
                loop: true,
                breakpoints: {
                    0: {
                        slidesPerView: 1,
                    },

                    576: {
                        slidesPerView: 2,
                    },

                    992: {
                        slidesPerView: 3,
                    },

                    1400: {
                        slidesPerView: 3,
                    },
                },
                autoplay: {
                    delay: 3000
                },
                speed: 1500,
                effect: "slide",

                pagination: {
                    el: ".swiper-pagination",
                    clickable: true
                },
                on: {
                    slideChangeTransitionStart: () => {
                        document
                            .querySelectorAll(".text-box")
                            .forEach((el) => el.classList.remove("active"));
                    },
                    slideChangeTransitionEnd: () => {
                        const activeSlide = document.querySelector(
                            ".swiper-slide-active .text-box"
                        );
                        if (activeSlide) activeSlide.classList.add("active");
                    },
                },
            });
        </script>
            <script>
        window.productsSwiper = new Swiper(".Swiper-products", {
            loop: true,
            breakpoints: {
                0: {
                    slidesPerView: 1,
                },

                576: {
                    slidesPerView: 2,
                },

                992: {
                    slidesPerView: 4,
                },

                1400: {
                    slidesPerView: 4,
                },
            },
            autoplay: {
                delay: 3000
            },
            speed: 1500,
            effect: "slide",
            spaceBetween: 30,
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            on: {
                slideChangeTransitionStart: () => {
                    document
                        .querySelectorAll(".text-box")
                        .forEach((el) => el.classList.remove("active"));
                },
                slideChangeTransitionEnd: () => {
                    const activeSlide = document.querySelector(
                        ".swiper-slide-active .text-box"
                    );
                    if (activeSlide) activeSlide.classList.add("active");
                },
            },
        });
    </script>
        <script>
        AOS.init({
            duration: 1000,
            easing: "ease-in-out",

            offset: 100,
        });

        window.projectSwiper = new Swiper(".project-swiper", {
            slidesPerView: 3,
            speed: 1500,
            spaceBetween: 30,
            autoplay: {
                delay: 3000
            },
            loop: true,

            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                320: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1200: {
                    slidesPerView: 3
                },
            },
        });
    </script>

    
    <script>
        window.addEventListener("scroll", function() {
            const header = document.getElementById("mainHeader");
            if (window.scrollY > 50) {
                header.classList.add("sticky");
            } else {
                header.classList.remove("sticky");
            }
        });

        const menuToggle = document.getElementById("menuToggle");
        const mobileMenu = document.getElementById("mobileMenu");
        const closeMenu = document.getElementById("closeMenu");

        console.log("menuToggle:", menuToggle);
        console.log("mobileMenu:", mobileMenu);
        console.log("closeMenu:", closeMenu);

        if (menuToggle && mobileMenu && closeMenu) {
            menuToggle.addEventListener("click", () => {
                mobileMenu.classList.add("active");
                document.body.style.overflow = "hidden";
            });

            closeMenu.addEventListener("click", () => {
                mobileMenu.classList.remove("active");
                document.body.style.overflow = "auto";
            });
        } else {
            console.error("Elements not found! Check your HTML IDs");
        }
    </script>

</body>

</html>

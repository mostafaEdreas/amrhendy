@php
    $supportedLocales = config('laravellocalization.supportedLocales', []);
    $currentLocale = app()->getLocale();

    $flags = [
        'en' => '🇺🇸',
        'ar' => '🇸🇦',
        'fr' => '🇫🇷',
        'de' => '🇩🇪',
        'es' => '🇪🇸',
        'it' => '🇮🇹',
        'pt' => '🇵🇹',
        'ru' => '🇷🇺',
        'zh' => '🇨🇳',
        'ja' => '🇯🇵',
        'ko' => '🇰🇷',
        'tr' => '🇹🇷',
    ];
@endphp


<header class="header" id="header">


    <header class="main-header" id="mainHeader">
        <nav class="navbar container-fluid px-4 py-3">
            <!-- Mobile toggle -->
            <button class="navbar-toggler d-lg-none" id="menuToggle">
                <i class="fas fa-bars fs-3"></i>
            </button>

            <!-- Left Links -->
            <div class="nav-left d-none d-lg-flex">
                <ul>
                    @foreach ($menus->take((int)$menus->count() / 2) as $menu) 
                        @if (in_array($menu->segment, ['home', '/']))
                            <li><a href="{{ $menu->link }}">{{ $menu->name }}</a></li>
                            
                         @else
                            <li><a href="{{ $menu->link }}">{{ $menu->name }}</a></li>
                        @endif
                    @endforeach
                </ul>
            </div>

            <!-- Logo -->
            <div class="nav-logo mx-auto">
                <a href="{{ Path::appUrl('/') }}">
                    <img src="{{ config('configrations.site_logo') }}" alt="Logo">
                </a>
            </div>

            <!-- Right Links -->
            <div class="nav-right d-none d-lg-flex">
                <ul>
                     @foreach ($menus->skip((int)$menus->count() / 2) as $menu) 
                        @if (in_array($menu->segment, ['home', '/' , '/home']))
                            <li><a href="{{ Path::appUrl('/') }}">{{ $menu->name }}</a></li>
                        @else
                            <li><a href="{{ $menu->link }}">{{ $menu->name }}</a></li>
                        @endif
                    @endforeach
                      @foreach ($supportedLocales as $code => $language)
                            @if ($code !== $currentLocale)
                                <li class="lang-switch"><a href="{{ \App\Helpers\LocalizationHelper::getCurrentPageLocalizedUrl($code) }}"> {{ '🌐' }} {{ $language['native'] }}</a></li>
                                @break
                            @endif
                        @endforeach

                </ul>
            </div>
        </nav>

        <!-- Mobile Menu -->
        <div class="mobile-menu" id="mobileMenu">
            <button class="close-menu" id="closeMenu"><i class="fas fa-times"></i></button>
            <ul>
                    @foreach ($menus->skip((int)$menu->count() / 2) as $menu) 
                        @if (in_array($menu->segment, ['home', '/' , '/home']))
                            <li><a href="{{ Path::appUrl('/') }}">{{ $menu->name }}</a></li>
                        @else
                            <li><a href="{{ $menu->link }}">{{ $menu->name }}</a></li>
                        @endif
                    @endforeach
               
                    @foreach ($supportedLocales as $code => $language)
                        @if ($code !== $currentLocale)
                            <li class="lang-switch"><a href="{{ \App\Helpers\LocalizationHelper::getCurrentPageLocalizedUrl($code) }}"> {{ '🌐' }} {{ $language['native'] }}</a></li>
                            @break
                        @endif
                    @endforeach
            </ul>
        </div>
    </header>

    <!-- ... rest of your HTML ... -->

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
</header>

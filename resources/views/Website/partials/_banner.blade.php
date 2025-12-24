


<div id="hero-pages" data-title="About Us" data-breadcrumb="About Us">
    <!-- Hero Section -->
    <section class="hero-pages position-relative d-flex align-items-center"
        style="
    height: 50vh;
    background: url({{ $section->image_path }}) top/cover no-repeat;
    position: relative;
  ">
        <div class="overlay"></div>
        <div class="container text-center text-white hero-content z-3">
            <h1 class="display-3 fw-bold mb-4 wow fadeInDown" data-wow-delay="0.3s">
              {{ $section->name }}
            </h1>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb d-flex justify-content-center gap-2 align-items-center text-white wow fadeInUp"
                    data-wow-delay="0.7s">
                    <li class="breadcrumb-item fs-4">
                        <a class="text-white-50 text-decoration-none"  href="{{ Path::AppUrl('/') }}">@lang('website.home')</a>
                    </li>
                    <li class="fs-4">/</li>
                    <li class="breadcrumb-item fw-bold active fs-4 text-white" aria-current="page">
                      {{ $section->name }}
                    </li>
                </ol>
            </nav>
        </div>
    </section>

</div>

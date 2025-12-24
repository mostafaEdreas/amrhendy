


<section class="projects-section py-5" id="projects">

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-5" data-aos="fade-up">
            <div class="header-section">
                @foreach ($sections->where('key', 'projects') as $section)
                    <h2>{{ $section->name }}</h2>
                    <p>
                        {{ $section->title }}
                    </p>
                @endforeach
            </div>
            <a href="{{ Path::AppUrl('projects') }}" class="btn-send d-md-block d-none" data-aos="zoom-in"
                data-aos-delay="200">
                <span class="btn-content">
                    <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    <span class="btn-text" data-text="View All"> @lang('dashboard.more_projects')</span>
                </span>
            </a>
        </div>

        <!-- Swiper -->
        <div class="swiper project-swiper" data-aos="fade-up" data-aos-delay="300">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                @foreach ($projects as $key => $project)
                    <div class="swiper-slide">
                        <div class="project-card position-relative rounded-4">
                            <a href="{{ $project->image_path }}" data-fancybox="gallery{{ $key }}"
                                data-caption="Modern Living Room Design">
                                <img src="{{ $project->image_path }}" class="w-100 rounded-4" alt="Project 1" />
                            </a>
                            <div style="display:none;">
                                @foreach ($project->images as $image)
                                    <a href="{{ $iamge->image_url }}" data-fancybox="{{ $key }}"
                                        data-caption="Modern Villa - Bedroom Design"></a>
                                @endforeach
                            </div>


                            <div class="p-4 position-absolute content-card">
                                <div class="position-relative z-2 text-white w-75">
                                    <h5>{{ $project->name }}</h5>
                                </div>
                                <div class="position-absolute btn-bg">
                                    <a href="{{ $project->link }}"><i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="swiper-navigation d-md-block d-none position-absolute" data-aos="fade-up" data-aos-delay="300">
            <div class="swiper-button-prev">
                <i class="fas fa-chevron-left"></i>
            </div>
            <div class="swiper-button-next">
                <i class="fas fa-chevron-right"></i>
            </div>
        </div>
        <a href="{{ Path::AppUrl('projects') }}" class="btn-send d-md-none d-block mt-4" data-aos="zoom-in" data-aos-delay="200">
            <span class="btn-content">
                <span class="btn-icon"><i class="fa-solid fa-arrow-right"></i></span>
                <span class="btn-text" data-text="View All"> @lang('dashboard.more_projects')</span>
            </span>
        </a>
    </div>


</section>

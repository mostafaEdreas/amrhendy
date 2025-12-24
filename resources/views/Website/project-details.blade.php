<x-website.layout>

    <section class="service-details-section py-5">
        <div class="container px-md-5 px-3 py-5">
            <div class="row g-5 align-items-start">
                <div class="col-lg-8">
                    <div class="card-content position-relative overflow-hidden shadow-lg bg-white rounded-4">
                        <img src="{{ $project->image_path }}" alt="Interior Design"
                            class="card-img-top w-100 object-fit-cover" height="500" />
                        <div class="p-4">
                            <h3 class="fw-bold mb-3 text-black">
                                {{ $project->name }}
                            </h3>
                            <p class="text-black-50 mb-4 fs-6">
                                {!! $project->long_desc !!}
                            </p>


                        </div>
                    </div>
                    <div class="gallery-section py-5">

                        <div class="row g-5">
                            <!-- Image 1 -->
                            @foreach ($project->projectImages as $image)
                                <div class="col-lg-6 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                                    <a href="{{ $image->image_url }}" data-fancybox="gallery">
                                        <img src="{{ $image->image_url }}"
                                            class="w-100 rounded-4 shadow-sm gallery-img" />
                                    </a>
                                </div>
                            @endforeach






                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="sidebar p-4 rounded-4">
                        <h5 class="fw-bold mb-4 text-white">@lang('website.more_projects')</h5>
                        <ul class="list-unstyled list-services">
                             @foreach ($projects as $projectD)
                                <li class="mb-3">
                                    <a href="{{ $projectD->link }}"
                                        class="text-decoration-none w-100 py-2 fw-semibold d-flex align-items-center">
                                        <i class="fas fa-chevron-right me-2"></i> {{ $projectD->name }}
                                    </a>
                                </li>
                            @endforeach
                                
                    
                        </ul>
                    </div>

                    <div class="contact-box mt-4 rounded-4 shadow bg-white">
                        <div class="row align-items-stretch g-0" data-aos="fade-up" data-aos-delay="100"
                            data-aos-duration="1000">
                            <!-- Form -->
                            <div class="col-lg-12" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1000">
                                <div class="contact-form-wrapper p-3 h-100">
                                    <h5 class="fw-bold mb-4 text-second">@lang('website.Get in touch with us')</h5>
                                     <x-website.partials.contact-form />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
</x-website.layout>

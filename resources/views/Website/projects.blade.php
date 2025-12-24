<x-website.layout>

    @foreach($sections->where('key' ,'projects')->take(1) as $section)
     
            @include('Website.partials._banner')
    @endforeach
   


       <section class="projects-section py-5">
      <div class="container py-5">
        <div class="row g-4" data-aos="fade-up" data-aos-delay="300">
          <!-- Project 1 -->


                          @foreach ($projects as $key => $project)
                   <div class="col-lg-4 col-md-6">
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
    </section>
</x-website.layout>

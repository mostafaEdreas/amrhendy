   @if ($teams->isNotEmpty())

      
       <section class="py-5">
           <div class="container py-5">
               <div class="header text-center">
                   @foreach ($sections->where('key' , 'team')->take(1) as $section)
                       <h2 class="fw-bold mb-3 text-nowrap wow fadeInDown" data-wow-delay="0.5s">
                          {{ $section->name }}
                       </h2>
                       <p class="wow fadeInUp mb-5" data-wow-delay="0.7s">
                           {{ $section->title }}
                       </p>
                   @endforeach
               </div>

               <div class="row g-4 team-section">
                  @foreach ($teams as $team)
                   <div class="col-sm-6 col-lg-3 wow fadeInUp" data-wow-delay="0.8s">
                       <div class="team-card h-100 text-center position-relative">
                           <div class="team-photo">
                               <div class="team-social">
                                   <a href="{{$team->facebook}}"><i class="fab fa-facebook-f"></i></a>
                                   <a href="{{$team->twitter}}"><i class="fab fa-x-twitter"></i></a>
                                   <a href="{{$team->instagram}}"><i class="fab fa-instagram"></i></a>
                               </div>
                               <img src="{{ $team->image_path }}" alt="Team Member" class="img-fluid" />
                           </div>
                           <h5 class="team-name mt-4 mb-1">{{ $team ->name }}</h5>
                           <p class="team-title mb-0">{{ $team ->position }}</p>
                       </div>
                   </div>
                   @endforeach
                  
               </div>
           </div>
       </section>

   @endif

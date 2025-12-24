<section class="gallery-section py-5" id="gallery">
    <div class="container">
        <div class="row g-5">
            <!-- Image 1 -->
            @foreach ($gallery_photos as $album)
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                    <a href="{{ $album->image_path }}" data-fancybox data-caption="Modern Living Room Design">
                        <img src="{{ $album->image_path }}" class="w-100 rounded-4 shadow-sm gallery-img"
                            alt="Modern Living Room" />
                    </a>
                </div>
            @endforeach

        </div>
    </div>
</section>

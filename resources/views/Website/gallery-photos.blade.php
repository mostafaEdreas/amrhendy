<x-website.layout>



    @foreach($sections->where('key' ,'photos')->take(1) as $section)
     
            @include('Website.partials._banner')
    @endforeach
    <!-- end banner -->
    <!-- start about section -->
    @include('Website.partials._gallery_images', ['albums' => $gallery_photos])
    <!-- end about section -->
</x-website.layout>

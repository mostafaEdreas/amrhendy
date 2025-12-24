<x-website.layout>

    <!-- start banner -->
    @foreach($sections->where('key' ,'about')->take(1) as $section)
     
            @include('Website.partials._banner')
    @endforeach
    <!-- end banner -->
    <!-- start about section -->
    @include('Website.about-partials._about', ['about' => $about])
    @include('Website.about-partials._statistics', ['aboutStrucs' => $about_structs])

    <!-- end about section -->
</x-website.layout>

<x-website.layout>

    <!-- start banner -->
   
        @foreach($sections->where('key' ,'products')->take(1) as $section)
     
            @include('Website.partials._banner')
    @endforeach
    <!-- end banner -->

    <div class="products-page">
        <div class="container py-5">
            <div class="d-flex justify-content-between align-items-center mb-5" data-aos="fade-up">

            </div>

            <div class="row">
                @foreach ($products as $product)
                    <div class="col-md-4">
                        <a href="{{ $product->link }}">
                            <div class="product-card">

                                <img src="{{ $product->image_path }}" alt="Healthy Lifestyle" />
                                <div class="text-box">
                                    <h2>{{ $product->name }}</h2>
                                </div>
                            </div>
                        </a>

                    </div>
                @endforeach

            </div>

        </div>
    </div>


</x-website.layout>

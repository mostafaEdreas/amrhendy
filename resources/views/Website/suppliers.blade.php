<x-website.layout>

    <!-- start banner -->
    @foreach ($sections as $section)
        @if ($section->key == 'supplier')
            @include('Website.partials._banner', ['banner' => $section])
        @endif
    @endforeach
    <!-- end banner -->

    <!--==========================Services==========================-->
    @if ($suppliers->isNotEmpty())


    <section class="suppliers py-5">
      <div class="container py-5 text-center">
        <!-- Grid Cards -->
        <div class="row g-5">
          <!-- كارد 1 -->
          @foreach ($suppliers as $supplier)
            <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-3 d-flex align-items-center justify-content-center">
                        <img src="{{$supplier->logo_path}}" class="img-fluid object-fit-contain" alt="Supplier 1" />
                    </div>
                </div>
            </div>
          @endforeach

          <!-- كارد 2 -->


          <!-- كرر بقية الصور بنفس النمط -->
        </div>

        <!-- زر -->
      </div>
    </section>
        <!--==========================Services==========================-->
    @endif

    <!-- end Services Section-->


</x-website.layout>

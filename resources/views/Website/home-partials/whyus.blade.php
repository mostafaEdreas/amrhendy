        <!--------------------------------- Why DHI --------------------------------------->
        <section class="why-section">
            <!--<div class="bg-layer parallax-bg" data-parallax='{"y": 100}' style="background-image: url(https://www.dhiegypt.com/resources/assets/front/images/background/banner.jpg);"></div>-->
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-12 text-center">
                        @foreach ($sections as $key => $section)
                            @if ($key == 'whyus')
                                <div class="sec-title">
                                    <span class="sub-title">{{ $section->title }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                    @foreach ($about_structs as $aboutStruc)
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <div class="card">
                                <div class="card-header">
                                    <h3>{{ $aboutStruc->name }}</h3>
                                </div>
                                <div class="card-body">
                                    <p>
                                    <p {!!  $aboutStruc->long_desc !!}</p>
                                    <div class="attachment-container search-images">
                                        <div class="image-container hide-from-message-actions ng-star-inserted">
                                            <div class="overlay-container ng-star-inserted">&nbsp;</div>
                                        </div>
                                    </div>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
        <!--------------------------------- Why DHI --------------------------------------->

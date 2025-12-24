        <section class="whychoous-2-section">
            <div class="pattern-layer">
                <div class="pattern-1" style="background-image: url({{ Path::FrontImage('shape/shape-20.png') }});"></div>
                <div class="pattern-2" style="background-image: url({{ Path::FrontImage('shape/shape-21.png') }});"></div>
            </div>
            <div class="auto-container">
                <div class="section_heading text-center mb_40">
                    <h2 class="section_heading_title_big mb_20">@lang('website.our_certificates')</h2>

                </div>
                <div class="row">
                     @foreach ($clients as $client)
                    <div class="col-lg-4 col-md-6">

                        <div class="whychoous-1-icon">
                            <img src="{{ $client->logo_path }}" alt="{{ $client->name }}">
                        </div>


                    </div>
                     @endforeach
                    

                </div>
            </div>
        </section>
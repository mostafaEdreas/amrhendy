        <section class="cta-1-section">
            <div class="cta-1-bg" data-parallax='{"y": 30}'
                style="background-image: url({{ Path::FrontImage('background/bg-1.jpg') }});"></div>
            <div class="auto-container">
                <div class="section_heading text-center mb_40">
                    <h2 class="section_heading_title_big c_light fs_70"> 
                        {{ $sections->firstWhere('key','cta')?->name }} 
                    </h2>
                </div>
                <div class="text-center">
                    <div class="cta-1-link-bt">
                        <a href="{{Path::appUrl('contact-us')}}" class="btn-1">
                            {{ $sections->firstWhere('key','cta')?->title  }}
                            <span></span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
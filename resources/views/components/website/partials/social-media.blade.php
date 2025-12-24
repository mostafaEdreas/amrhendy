

        <div
      class="social-icon position-fixed bottom-0 d-flex flex-column gap-1 z-3 wow fadeInRight"
      data-wow-duration="1s"
    >
     @foreach ($phones->where('type' , 'phone')->take(1) as $phone)
      <a
        href="tel:{{ $phone->code }}{{ $phone->phone }}"
        class="btn d-flex align-items-center justify-content-center"
      >
        <i class="fas fa-phone"></i>
      </a>
       @endforeach
         @foreach ($phones->where('type' , 'whatsapp')->take(1) as $phone)
      <a
        href="http://wa.me/{{ $phone->code }}{{ $phone->phone }}"
        target="_blank"
        class="btn d-flex align-items-center justify-content-center"
      >
        <i class="fab fa-whatsapp"></i>
      </a>
       @endforeach
      <!-- Back To Top start -->
    </div>
    <div class="back-to-top wow fadeInRight">
      <a id="back-top" class>
        <i class="fas fa-long-arrow-up"></i>
      </a>
    </div>
    <!-- Scroll to top end -->



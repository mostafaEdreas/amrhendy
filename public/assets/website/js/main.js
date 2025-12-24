(function ($) {
  "use strict";
  function loader() {
    $(window).on("load", function () {
      $(".loading").addClass("loaded");
      $(".loading").delay(1000).fadeOut();
    });
  }

  loader();
})(jQuery);
 // Sticky Header
 
// Back To Top Slider
document.addEventListener("DOMContentLoaded", function () {
  const backTopDiv = document.querySelector(".back-to-top");
  const backTopLink = document.getElementById("back-top");

  // Show/hide button on scroll
  window.addEventListener("scroll", function () {
    if (window.scrollY > 100) {
      backTopDiv.classList.add("show");
    } else {
      backTopDiv.classList.remove("show");
    }
  });

  // Scroll to top when clicked
  backTopLink.addEventListener("click", function (e) {
    e.preventDefault();
    window.scrollTo({
      top: 0,
      behavior: "smooth",
    });
  });
  
});



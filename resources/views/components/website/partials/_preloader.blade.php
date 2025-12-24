

 <div class="loading" id="loader">

     <!-- HTML -->
     <div id="preloader" class="preloader" aria-hidden="true">
         <div class="preloader-inner">
             <div class="pulse-circle" role="img" aria-label="Loading">
                 <img src="{{ config('configrations.site_logo') }}" alt="Logo" />
             </div>
         </div>
     </div>

     <!-- CSS -->
     <style>
         .preloader {
             position: fixed;
             inset: 0;
             display: grid;
             place-items: center;
             background: linear-gradient(180deg, rgba(255, 255, 255, 0.95), rgba(245, 245, 245, 0.95));
             z-index: 9999;
             transition: opacity 450ms ease, visibility 450ms ease;
             opacity: 1;
             visibility: visible;
             -webkit-backdrop-filter: blur(4px);
             backdrop-filter: blur(4px);
         }

         .preloader.loaded {
             opacity: 0;
             visibility: hidden;
             pointer-events: none;
         }

         .preloader-inner {
             text-align: center;
             transform: translateY(-10px);
         }

         /* circle with soft shadow and rotating ring */
         .pulse-circle {
             width: 128px;
             height: 128px;
             border-radius: 50%;
             display: grid;
             place-items: center;
             margin: 0 auto 14px;
             background: radial-gradient(circle at 30% 20%, rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0));
             box-shadow: 0 10px 30px rgba(20, 20, 30, 0.12), inset 0 -6px 20px rgba(0, 0, 0, 0.04);
             position: relative;
             overflow: visible;
         }

         .pulse-circle img {
             width: 68%;
             height: 68%;
             object-fit: contain;
             transform-origin: center;
             animation: logo-bob 1600ms ease-in-out infinite;
             will-change: transform;
         }

         /* subtle pulsing halo */
         .pulse-circle::after {
             content: "";
             position: absolute;
             inset: -10px;
             border-radius: 50%;
             background: radial-gradient(circle, rgba(100, 140, 255, 0.14), transparent 40%);
             filter: blur(10px);
             opacity: 0.9;
             animation: halo-pulse 1800ms ease-in-out infinite;
         }

         /* rotating thin ring */
         .preloader-inner::before {
             content: "";
             position: absolute;
             width: 180px;
             height: 180px;
             border-radius: 50%;
             border: 2px solid rgba(0, 0, 0, 0.04);
             top: calc(50% - 90px);
             left: 50%;
             transform: translateX(-50%);
             animation: ring-rotate 2200ms linear infinite;
             pointer-events: none;
         }

         .preloader-text {
             font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
             font-size: 14px;
             color: #4a4a4a;
             opacity: 0.95;
         }

         /* keyframes */
         @keyframes halo-pulse {
             0% {
                 transform: scale(0.95);
                 opacity: 0.7;
             }

             50% {
                 transform: scale(1.12);
                 opacity: 1;
             }

             100% {
                 transform: scale(0.95);
                 opacity: 0.7;
             }
         }

         @keyframes logo-bob {
             0% {
                 transform: translateY(0) rotate(0.0deg) scale(1);
             }

             25% {
                 transform: translateY(-6px) rotate(-1.2deg) scale(1.02);
             }

             50% {
                 transform: translateY(0) rotate(0.0deg) scale(1);
             }

             75% {
                 transform: translateY(6px) rotate(1.2deg) scale(0.99);
             }

             100% {
                 transform: translateY(0) rotate(0.0deg) scale(1);
             }
         }

         @keyframes ring-rotate {
             from {
                 transform: translateX(-50%) rotate(0deg);
             }

             to {
                 transform: translateX(-50%) rotate(360deg);
             }
         }

         /* responsive sizing */
         @media (max-width: 420px) {
             .pulse-circle {
                 width: 96px;
                 height: 96px;
             }

             .preloader-inner::before {
                 width: 140px;
                 height: 140px;
                 top: calc(50% - 70px);
             }
         }
     </style>

     <!-- JS -->
     <script>
         // Hide preloader when page is fully loaded. Adjust fallback timeout if needed.
         (function() {
             const pre = document.getElementById('preloader');

             // When everything loaded
             window.addEventListener('load', () => {
                 // small delay to let the user see the finish frame (optional)
                 setTimeout(() => pre.classList.add('loaded'), 100);
             });

             // safety fallback: if load takes too long, hide after 8s
             setTimeout(() => pre.classList.add('loaded'), 500);
         })();
     </script>

 </div>

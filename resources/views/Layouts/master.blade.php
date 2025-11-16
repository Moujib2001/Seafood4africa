<!Doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title')</title>
    <meta name="author" content="Smart Expos">
    <meta name="description" content="@yield('description')">
    <meta name="keywords" content="Forum de la pêche à Dakhla, Événements B2B à Dakhla, Industrie de la pêche à Dakhla, solutions durables pour la pêche en Afrique ,Halieutis, poissons maroc, pêche au Maroc, salon Dakhla, la pêche, Dakhla pêche, forum pêche, pêche durable, salon aquaculture, économie bleue, industrie africa">
    <meta name="robots" content="INDEX,FOLLOW">
   

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicons - Place favicon.ico in the root directory -->
    <link rel="icon" type="image/png" href="{{asset('assets/img/favicons/favicon.webp')}}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">

    <!--==============================
	  Google Fonts
	============================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo:wght@400;500;600;700;800&amp;family=Inter&amp;display=swap" rel="stylesheet">

    <!--==============================
	    All CSS File
	============================== -->
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <!-- Fontawesome Icon -->
    <link rel="stylesheet" href="{{asset('assets/css/fontawesome.min.css')}}">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="{{asset('assets/css/magnific-popup.min.css')}}">
    <!-- Slick Slider -->
    <link rel="stylesheet" href="{{asset('assets/css/slick.min.css')}}">
    <!-- Theme Custom CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-THMD9JMG');</script>
<!-- End Google Tag Manager -->


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-YYL020TGQ3"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-YYL020TGQ3');
</script>

</head>

<body>


@include('Parcial.navbar')
    <!-- Always Visible Participation Button -->
@yield('content')
@include('Parcial.footer')

<!-- WhatsApp Button and Circular Menu -->
<div id="whatsapp-container">
    <!-- Circular WhatsApp Button -->
    <a href="{{route('visiteur')}}" class="whatsapp-button ">visit<i class="fas fa-arrow-up"></i></a>
    
    <!-- Always Visible Circular Participation Button -->
    <a href="{{route('exibiteur')}}" class="participation-button">Exibit<i class="fas fa-arrow-down"></i> </a>
</div>

<style>
   
    .whatsapp-button {
        display: inline-block;
        width: 85px;
        height: 80px;
        background-color:gray; 
        color: #fff; 
        text-decoration: none;
        border-radius: 50%;
        text-align: center;
        line-height: 80px; 
        font-size: 14px;
        font-weight: bold;
        position: fixed;
        bottom: 20px;
        right: 10px;
        box-shadow: 0 0 15px rgba(0, 255, 0, 0.8), 0 0 30px rgba(0, 255, 0, 0.6); 
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        z-index: 1000;
        animation: glow 1.5s infinite alternate, shake 0.5s infinite ease-in-out; 
    }

    .whatsapp-button:hover {
        transform: translateY(-10px);
        box-shadow: 0 0 25px rgba(0, 255, 0, 1), 0 0 50px rgba(0, 255, 0, 0.8); 
    }

   
    .participation-button {
        display: inline-block;
        width: 85px;
        height: 80px;
        padding-left: 3px;
        background-color: #0F6BAC;
        color: #fff;
        text-decoration: none;
        border-radius: 50%;
        text-align: center;
        line-height: 80px;
        font-size: 14px;
        font-weight: bold;
        position: fixed;
        transform: translateY(-10px);
        bottom: 100px;
        right: 10px; /* Adjust position as needed */
        box-shadow: 0 0 15px rgba(255, 255, 255, 0.8), 0 0 30px rgba(255, 255, 255, 0.6); 
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        z-index: 1000;
        animation: glow 1.5s infinite alternate, shake 0.5s infinite ease-in-out;
    }

    .participation-button:hover {
        transform: translateY(-10px);
        box-shadow: 0 0 25px rgba(255, 255, 255, 1), 0 0 50px rgba(255, 255, 255, 0.8); 
    }

    /* White glow effect */
    @keyframes glow {
        0% {
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.5), 0 0 20px rgba(255, 255, 255, 0.5);
        }
        100% {
            box-shadow: 0 0 20px rgba(255, 255, 255, 1), 0 0 40px rgba(255, 255, 255, 1);
        }
    }

    /* Shake effect to simulate vibration */

</style>




   <!--==============================
        All Js File
    ============================== -->
    <!-- Jquery -->

<script>

    
$(document).ready(function() {
    $('.popup-video').magnificPopup({
        type: 'iframe',
        mainClass: 'mfp-fade',
        removalDelay: 160,
        preloader: false,
        fixedContentPos: false
    });
});


</script>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('downloadBrochure').addEventListener('click', function() {
            const link = document.createElement('a');
            link.href = '{{ asset("assets/img/brochure_fr.pdf") }}';  
            link.download = 'brochure_fr.pdf'; 
            link.click();  
        });

        document.getElementById('Brochure2').addEventListener('click', function() {
            const link = document.createElement('a');
            link.href = '{{ asset("assets/img/brochure_en.pdf") }}';  
            link.download = 'brochure_en.pdf'; 
            link.click();  
        });
    });
</script>


    <script src="{{asset('assets/js/vendor/jquery-3.6.0.min.js')}}"></script>
    <!-- Bootstrap -->
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
    <!-- Slick Slider -->
    <script src="{{asset('assets/js/slick.min.js')}}"></script>
    <!-- Magnific Popup -->
    <script src="{{asset('assets/js/jquery.magnific-popup.min.js')}}"></script>
    <!-- Wow.js -->
    <script src="{{asset('assets/js/wow.min.js')}}"></script>
    <!-- Imagesloaded -->
    <script src="{{asset('assets/js/imagesloaded.pkgd.min.js')}}"></script>
    <!-- Main Js File -->
    <script src="{{asset('assets/js/main.js')}}"></script>



    <!-- Modal -->
<div class="modal fade" id="iframeModal" tabindex="-1" aria-labelledby="iframeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="iframeModalLabel">External Content</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <iframe id="iframeContent" src="" style="width: 100%; height: 80vh; border: none;"></iframe>
      </div>
    </div>
  </div>
</div>



<script>
    function openInIframe(url) {
    document.getElementById('iframeContent').src = url;
    var iframeModal = new bootstrap.Modal(document.getElementById('iframeModal'));
    iframeModal.show();
}

</script>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-WCBS5WXC5B"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-WCBS5WXC5B');
</script>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-THMD9JMG"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


</body>
</html>
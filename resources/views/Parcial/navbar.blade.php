<div class="vs-menu-wrapper">
<div class="vs-menu-area text-center">
<button class="vs-menu-toggle"><i class="fal fa-times"></i></button>
<div class="mobile-logo">
<a href="{{route('home')}}"><img src="{{asset('assets/img/logo-seafood4africa.png')}}" alt="Logo du Forum africa de l'industrie de la peches et de l'quaculture seafood4africa"></a>
</div>
<div class="vs-mobile-menu">
<ul>
<li ><a href="{{route('about')}}">About</a></li>
<li><a href="{{route('programme')}}">Programme</a></li>
<li><a href="javascript:void(0);" id="downloadBrochure">Brochure FR</a></li>
<li><a href="javascript:void(0);" id="Brochure2">Brochure EN</a></li>
<li><a href="{{route('faq')}}" id="downloadBrochure">Q&A</a></li>
<li><a href="{{route('blog')}}">Testimonials</a></li>
<li><a href="{{route('exhibit')}}">EXIBIT</a></li>
<li><a  href="{{route('visiteur')}}">VISITOR</a></li>
<li><a  href="{{route('exibiteur')}}">EXHIBITOR</a></li>
<li><a href="{{route('programme')}}">Contact</a></li>
</ul>
</div>
</div>
</div>
    <!--==============================
     Preloader
    ==============================-->
<!-- <div class="preloader">
<button class="vs-btn preloaderCls">Cancel Preloader </button>
<div class="preloader-inner text-center">
<img src="{{asset('assets/img/logo seafood4africa.webp')}}" width="250px" alt="Logo du Forum africa de l'industrie de la peches et de l'quaculture seafood4africa">
<span class="loader"></span>
</div>
</div> -->
    <!--==============================
    Sidemenu
    ============================== -->

    <!--==============================
  
    Header Area
    ==============================-->
<header class="vs-header header-layout5">
<div class="sticky-wrapper">
<div class="sticky-active">
<div class="vs-container2">
<div class="row align-items-center justify-content-center">
<div class="col-auto align-self-stretch">
<div class="vs-logo style2">
<a href="{{route('home')}}" class="d-none d-xl-block"><img src="{{asset('assets/img/logo-seafood4africa.png')}}" alt="Logo du Forum africa de l'industrie de la peches et de l'quaculture seafood4africa"></a>
<a href="{{route('home')}}" class="d-block d-xl-none"><img src="{{asset('assets/img/logo-seafood4africa.png')}}" alt="Logo du Forum africa de l'industrie de la peches et de l'quaculture seafood4africa"></a>
<a href="{{route('home')}}" class="sticky-logo"><img src="{{asset('assets/img/logo-seafood4africa.png')}}" alt="Logo du Forum africa de l'industrie de la peches et de l'quaculture seafood4africa"></a>
</div>
</div>
<div class="col mx-0">
<div class="row gx-50 align-items-center ">
<div class="col d-flex align-items-center justify-content-around">
<nav class="main-menu d-none d-lg-block">
<ul>
<li><a href="{{route('about')}}">{{ __('messages.about') }}</a></li>
<li><a href="{{route('exhibit')}}">{{ __('messages.exhibit') }}</a></li>
<li><a href="{{route('programme')}}">{{ __('messages.programme') }}</a>

<ul class="sub-menu">
<li><a href="{{route('programme')}}">{{ __('messages.programme') }}</a></li>
<li><a href="javascript:void(0);" id="downloadBrochure">{{ __('messages.brochureFr') }}</a></li>
<li><a href="javascript:void(0);" id="Brochure2">{{ __('messages.brochureEn') }}</a></li>
</ul>

</li>
<li><a href="{{route('hotel')}}">{{ __('messages.Hotel/Travel') }}</a></li>
<li><a href="">Blog/Faq</a>
<ul class="sub-menu">
<li><a href="{{route('faq')}}">faq</a></li>
<li><a href="{{route('blog')}}" >blog</a></li>
</ul>
</li>
<li><a href="{{route('contact')}}">{{ __('messages.Contact') }}</a></li>
</ul>
</nav>
<div class="d-flex align-items-center">
<div class="dropdown">
<button class="dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
<i class="fas fa-globe"></i> {{ strtoupper(app()->getLocale()) }}
</button>
<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1" style="margin: 0px;">
<li><a class="dropdown-item" style="color:white;" href="{{ route('switch.language', ['lang' => 'fr']) }}">Français</a></li>
<li><a class="dropdown-item"  style="color:white;"href="{{ route('switch.language', ['lang' => 'en']) }}">English</a></li>
<li><a class="dropdown-item" style="color:white;" href="{{ route('switch.language', ['lang' => 'ar']) }}">العربية</a></li>
</ul>
</div>
</div>
</div>
<div class="col-auto d-lg-none">
<button class="vs-menu-toggle d-inline-block">
<i class="fal fa-bars"></i>                                           
</button>
</div>
</div>
</div>
<div class="col-auto  d-xl-block">
<div class="row align-items-center">
<div class="col-auto bar-area">
<div class="dropdown">
<button class=" dropdown-toggle" id="btnreserve" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
{{ __('messages.participation') }}
</button>
<ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
<li><a class="dropdown-item" href="{{route('visiteur')}}">{{ __('VISITOR') }}</a></li>
<li><a class="dropdown-item" href="{{route('exibiteur')}}">{{ __('EXHIBITOR') }}</a></li>
</ul>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</header>
 
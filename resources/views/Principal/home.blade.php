@extends('Layouts.master')

@section('description')
{{setting('site.description')}}
@endsection

@section('title')
{{setting('site.title')}}
@endsection

@section('content')
<!-- 
	Hero Area
	==============================-->
<!-- Hero Video Section -->

<section class="hero-video-section position-relative" style="height: 100vh; min-height: 600px; overflow: hidden;">
    <!-- Background Video -->
    <video 
        id="heroVideo" 
        autoplay 
        muted 
        loop 
        playsinline
        style="position: absolute; top: 50%; left: 50%; min-width: 100%; min-height: 100%; width: auto; height: auto; transform: translate(-50%, -50%); object-fit: cover; z-index: 1;">
        <source src="{{asset('assets/video/cérémonie_d-ouverture-l-exposition.mp4')}}" type="video/mp4">
    </video>
    
    <!-- Dark Overlay for better text readability -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient( rgba(0, 0, 0, 0.6) 50%); z-index: 2;"></div>
    
    <!-- Animated Particles Overlay -->
    <div class="particles-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 3; pointer-events: none;">
        <div class="particle" style="position: absolute; top: 20%; left: 10%; width: 4px; height: 4px; background: rgba(255,255,255,0.6); border-radius: 50%; animation: floatUp 12s linear infinite;"></div>
        <div class="particle" style="position: absolute; top: 40%; left: 20%; width: 3px; height: 3px; background: rgba(255,255,255,0.5); border-radius: 50%; animation: floatUp 15s linear infinite 2s;"></div>
        <div class="particle" style="position: absolute; top: 60%; right: 15%; width: 5px; height: 5px; background: rgba(255,255,255,0.7); border-radius: 50%; animation: floatUp 18s linear infinite 4s;"></div>
        <div class="particle" style="position: absolute; top: 30%; right: 25%; width: 4px; height: 4px; background: rgba(255,255,255,0.6); border-radius: 50%; animation: floatUp 14s linear infinite 1s;"></div>
    </div>
    
    <!-- Hero Content -->
    <div class="hero-content position-relative" style="z-index: 4; height: 100%; display: flex; align-items: center;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <!-- Main Title -->
                    <h1 class="hero-title wow fadeInUp" data-wow-delay="0.3s" style="color: #ffffff; font-size: 56px; font-weight: 800; margin-bottom: 25px; text-shadow: 0 4px 20px rgba(0,0,0,0.3); line-height: 1.2;">
                        {{ __('SEAFOOD4AFRICA 2026') }}
                    </h1>
                    
                    <!-- Subtitle -->
                    <p class="hero-subtitle wow fadeInUp" data-wow-delay="0.5s" style="color: rgba(255,255,255,0.95); font-size: 22px; margin-bottom: 35px; text-shadow: 0 2px 10px rgba(0,0,0,0.3); line-height: 1.6; max-width: 800px; margin-left: auto; margin-right: auto;">
                        {{ __('DAKHLA - 04 AU 06 FÉVRIER 2026') }}
                    </p>
                    
                    <!-- Stats Counter -->
                    <!-- <div class="hero-stats wow fadeInUp" data-wow-delay="0.7s" style="margin-top: 60px; display: flex; gap: 50px; justify-content: center; flex-wrap: wrap;">
                        <div class="stat-item" style="text-align: center;">
                            <h3 style="color: #ffffff; font-size: 48px; font-weight: 800; margin-bottom: 5px; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">+15</h3>
                            <p style="color: rgba(255,255,255,0.9); font-size: 16px; margin: 0;">{{ __('messages.conferences') }}</p>
                        </div>
                        <div class="stat-item" style="text-align: center;">
                            <h3 style="color: #ffffff; font-size: 48px; font-weight: 800; margin-bottom: 5px; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">+500</h3>
                            <p style="color: rgba(255,255,255,0.9); font-size: 16px; margin: 0;">{{ __('messages.participants') }}</p>
                        </div>
                        <div class="stat-item" style="text-align: center;">
                            <h3 style="color: #ffffff; font-size: 48px; font-weight: 800; margin-bottom: 5px; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">+50</h3>
                            <p style="color: rgba(255,255,255,0.9); font-size: 16px; margin: 0;">{{ __('messages.exhibitors') }}</p>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Down Indicator -->
    <div class="scroll-indicator" style="position: absolute; bottom: 40px; left: 50%; transform: translateX(-50%); z-index: 4; animation: bounce 2s infinite; cursor: pointer;">
        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 5V19M12 19L5 12M12 19L19 12" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    
    <!-- Video Controls -->
    <!-- <button id="videoToggle" class="video-control-btn" style="position: absolute; bottom: 30px; right: 30px; z-index: 5; width: 50px; height: 50px; background: rgba(255,255,255,0.2); backdrop-filter: blur(10px); border: 2px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;">
        <svg id="playIcon" width="24" height="24" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg" style="display: none;">
            <path d="M8 5V19L19 12L8 5Z"/>
        </svg>
        <svg id="pauseIcon" width="24" height="24" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg">
            <path d="M6 4H10V20H6V4Z"/>
            <path d="M14 4H18V20H14V4Z"/>
        </svg>
    </button> -->
</section>



<section class="mt-5">
<div class="container">
<div class="row g-4">
<div class="col-lg-6">
<div class="feature-style1">
<div class="feature-body">
<div class="row align-items-center">
<div class="col-md-auto col-12 position-relative">
<div class="feature-img">
<img src="{{asset('assets/img/feature/stand fenip.webp')}}" alt="stand fenip dans le salon halieutique">
</div>
<div class="icon-box1">
<div class="feature-icon">
<img src="{{asset('assets/img/icon/icon1.webp')}}" width="59px" alt="icon">
</div>
</div>
</div>
<div class="col">
<div class="feature-content">
<h3 class="feature-title">
<a class="text-inherit" href="{{route('exhibit')}}">{{ __('messages.titlecard1') }}</a>
</h3>
<p class="feature-text">{{ __('messages.paracard') }}</p>
<a href="{{route('exhibit')}}" class="vs-btn style3">{{ __('messages.partbutton1') }}<i class="far fa-arrow-right"></i>
</a>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="col-lg-6">
<div class="feature-style1">
<div class="feature-body">
<div class="row align-items-center">
<div class="col-md-auto col-12 position-relative">
<div class="feature-img">
<img src="{{asset('assets/img/feature/forum international de la peche.webp')}}" alt="des exposants au niveau du forum international de la peche">
</div>
<div class="icon-box1">
<div class="feature-icon">
<img src="{{asset('assets/img/icon/icon2.webp')}}"  width="59px" alt="icon">
</div>
</div>
</div>
<div class="col">
<div class="feature-content">
<h3 class="feature-title">
<a class="text-inherit" href="{{route('visiteur')}}">{{ __('messages.titlecard2') }}</a>
</h3>
<p class="feature-text">{{ __('messages.paracard2') }}</p>
<a href="{{route('visiteur')}}" class="vs-btn style3">{{ __('messages.partbutton1') }} <i class="far fa-arrow-right"></i>
</a>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>



<section class="about-section bg-white mt-5 space-extra-bottom position-relative overflow-hidden" style="padding: 80px 0;">
    <!-- Background Decorative Elements -->
    <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(88,192,239,0.1) 0%, transparent 70%); border-radius: 50%;"></div>
    <div style="position: absolute; bottom: -80px; left: -80px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(14,130,150,0.08) 0%, transparent 70%); border-radius: 50%;"></div>
    
    <div class="container position-relative" style="z-index: 2;">
        <!-- Centered Title Section -->
        <div class="title-wrapper text-center mb-5 wow fadeInUp" data-wow-delay="0.2s">
            <span class="sec-subtitle" style="color: #58c0ef; font-size: 16px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; display: inline-block; margin-bottom: 15px;">
                SeaFood4Africa
            </span>
            <h1 class="sec-title" style="color: #1a1a2e; font-size: 42px; font-weight: 700; line-height: 1.3; max-width: 900px; margin: 0 auto 20px;">
                {{ __('messages.title1') }}
            </h1>
            <div class="sec-line" style="width: 100px; height: 4px; background: linear-gradient(90deg, transparent, #58c0ef, transparent); margin: 0 auto;"></div>
        </div>

        <div class="row g-5 align-items-center">
            <!-- Left Side - Two Column Content -->
            <div class="col-lg-8">
                <div class="row g-4">
                    <!-- Image Column -->
                    <div class="col-md-6 wow fadeInLeft" data-wow-delay="0.3s">
                        <div class="image-wrapper" style="position: relative; border-radius: 20px; margin-top:-4rem; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease;">
                            <img src="{{asset('assets/img/about/image_minster.png')}}" 
                                 alt="Président de la Fédération Nationale des Industries de transformation et de valorisation des produits de la Pêche (FENIP)" 
                                 class="w-100" 
                                 style="display: block; transition: transform 0.4s ease;">
                            <!-- Overlay on Hover -->
                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(14,130,150,0.2) 0%, rgba(88,192,239,0.2) 100%); opacity: 0; transition: opacity 0.4s ease;"></div>
                        </div>
                    </div>
                    
                    <!-- Text Column - Left Aligned -->
                    <div class="col-md-6 wow fadeInRight" data-wow-delay="0.4s">
                        <div class="content-wrapper" style="height: 100%; display: flex; flex-direction: column; justify-content: center;">
                            <h2 class="about-title" style="color: #1a1a2e; font-size: 15px; font-weight: 700; margin-bottom: 20px; line-height: 1.4; text-align: justify;">
                                {{ __('messages.title2') }}
                            </h2>
                            <p class="explore-text" style="color: #666; font-size: 16px; line-height: 1.8; margin: 0; text-align: justify;">
                                {{ __('messages.text1') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Picture Box with Badge -->
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                <div class="picture-box position-relative" style="height: 100%;">
                    <!-- Main Image -->
                    <div class="main-image-wrapper" style="position: relative;  border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.15);">
                        <img src="{{asset('assets/img/about/Monsieur Mohamed Sadiki.webp')}}" 
                             alt="Ministre de l'Agriculture, de la Pêche maritime du Développement rural et des Eaux et Forêts" 
                             class="w-100" 
                             style="display: block;">
                        
                        <!-- Gradient Overlay -->
                        <div style="position: absolute; bottom: 0; left: 0; width: 100%; height: 50%; background: linear-gradient(to top, rgba(26,26,46,0.8) 0%, transparent 100%);"></div>
                    </div>
                    
                    <!-- Badge Overlay -->
                    <div class="badge-overlay" style="position: absolute; bottom: -30px; right: -20px; background: linear-gradient(135deg, #0e8296 0%, #58c0ef 100%); border-radius: 20px; padding: 30px 40px; box-shadow: 0 10px 30px rgba(14,130,150,0.4); min-width: 250px; z-index: 3;">
                        <div class="badge-content text-center" style="position: relative;">
                            <!-- Decorative Element -->
                            <div style="position: absolute; top: -15px; left: 50%; transform: translateX(-50%); width: 60px; height: 4px; background: rgba(255,255,255,0.3); border-radius: 2px;"></div>
                            
                            <h2 class="badge-number" style="color: #ffffff; font-size: 48px; font-weight: 800; margin: 0 0 10px 0; line-height: 1; text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                                +15
                            </h2>
                            <p class="badge-title" style="color: #ffffff; font-size: 18px; font-weight: 700; margin: 0 0 5px 0; text-transform: uppercase; letter-spacing: 1px;">
                                {{ __('messages.great') }}
                            </p>
                            <p class="badge-subtitle" style="color: rgba(255,255,255,0.9); font-size: 14px; margin: 0; font-weight: 500;">
                                {{ __('messages.CONFERENCES') }}
                            </p>
                            
                            <!-- Decorative Bottom Element -->
                            <div style="position: absolute; bottom: -15px; left: 50%; transform: translateX(-50%); width: 40px; height: 4px; background: rgba(255,255,255,0.3); border-radius: 2px;"></div>
                        </div>
                        
                        <!-- Floating Particles -->
                        <div style="position: absolute; top: 10px; right: 10px; width: 6px; height: 6px; background: rgba(255,255,255,0.6); border-radius: 50%; animation: float 3s ease-in-out infinite;"></div>
                        <div style="position: absolute; bottom: 20px; left: 15px; width: 4px; height: 4px; background: rgba(255,255,255,0.4); border-radius: 50%; animation: float 4s ease-in-out infinite reverse;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="bg-white space brand-layout1">
    <h2 class="sec-title text-center">Les invités d'honneur</h2>
        <div class="vs-container1 mt-3">
            <div class="brands style2">
                <div class="row gx-5 vs-carousel z-index-common" data-arrows="false" data-wow-delay="0.4s" data-slide-show="5"
                data-lg-slide-show="5" data-md-slide-show="3" data-xs-slide-show="1" data-center-mode="true" data-xl-center-mode="true"
                data-ml-center-mode="true" data-lg-center-mode="true" data-md-center-mode="true" data-sm-center-mode="true"
                data-xs-center-mode="true">
                    <div class="col-auto">
                        <div class="bran-img">
                            <img src="assets/img/brand/icon1.jfif" alt="brand">
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="bran-img">
                            <img src="assets/img/brand/icon2.jfif" alt="brand">
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="bran-img">
                            <img src="assets/img/brand/icon3.jfif" alt="brand">
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="bran-img">
                            <img src="assets/img/brand/icon4.png" alt="brand">
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="bran-img">
                            <img src="assets/img/brand/icon5.png" alt="brand">
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="bran-img">
                            <img src="assets/img/brand/icon6.jfif" alt="brand">
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="bran-img">
                            <img src="assets/img/brand/icon7.jfif" alt="brand">
                        </div>
                    </div>
              
                   
                </div>
            </div>
        </div>
    </div>


<section class="stats-section position-relative overflow-hidden" style="background: linear-gradient(180deg, #58c0ef 0%, #0e8296 100%); padding: 100px 0; margin-top: 80px;">
    <!-- Wave Top Border -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; overflow: hidden; line-height: 0;">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none" style="position: relative; display: block; width: calc(100% + 1.3px); height: 80px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" style="fill: #ffffff;"></path>
        </svg>
    </div>
    
    <!-- Animated Floating Particles -->
    <div class="particles-container" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; pointer-events: none;">
        <!-- Small dots -->
        <div class="particle" style="position: absolute; top: 10%; left: 8%; width: 4px; height: 4px; background: rgba(255,255,255,0.6); border-radius: 50%; animation: floatParticle 15s linear infinite;"></div>
        <div class="particle" style="position: absolute; top: 20%; left: 15%; width: 3px; height: 3px; background: rgba(255,255,255,0.5); border-radius: 50%; animation: floatParticle 18s linear infinite 2s;"></div>
        <div class="particle" style="position: absolute; top: 30%; left: 25%; width: 5px; height: 5px; background: rgba(255,255,255,0.7); border-radius: 50%; animation: floatParticle 20s linear infinite 4s;"></div>
        <div class="particle" style="position: absolute; top: 15%; right: 20%; width: 4px; height: 4px; background: rgba(255,255,255,0.6); border-radius: 50%; animation: floatParticle 16s linear infinite 1s;"></div>
        <div class="particle" style="position: absolute; top: 25%; right: 10%; width: 3px; height: 3px; background: rgba(255,255,255,0.5); border-radius: 50%; animation: floatParticle 22s linear infinite 3s;"></div>
        <div class="particle" style="position: absolute; top: 40%; left: 5%; width: 4px; height: 4px; background: rgba(255,255,255,0.6); border-radius: 50%; animation: floatParticle 19s linear infinite 5s;"></div>
        <div class="particle" style="position: absolute; top: 50%; left: 30%; width: 5px; height: 5px; background: rgba(255,255,255,0.7); border-radius: 50%; animation: floatParticle 17s linear infinite 2s;"></div>
        <div class="particle" style="position: absolute; top: 60%; right: 25%; width: 3px; height: 3px; background: rgba(255,255,255,0.5); border-radius: 50%; animation: floatParticle 21s linear infinite 6s;"></div>
        <div class="particle" style="position: absolute; top: 70%; left: 18%; width: 4px; height: 4px; background: rgba(255,255,255,0.6); border-radius: 50%; animation: floatParticle 18s linear infinite 1s;"></div>
        <div class="particle" style="position: absolute; top: 35%; right: 15%; width: 5px; height: 5px; background: rgba(255,255,255,0.7); border-radius: 50%; animation: floatParticle 20s linear infinite 4s;"></div>
        <div class="particle" style="position: absolute; bottom: 30%; left: 12%; width: 3px; height: 3px; background: rgba(255,255,255,0.5); border-radius: 50%; animation: floatParticle 16s linear infinite 3s;"></div>
        <div class="particle" style="position: absolute; bottom: 20%; right: 30%; width: 4px; height: 4px; background: rgba(255,255,255,0.6); border-radius: 50%; animation: floatParticle 19s linear infinite 5s;"></div>
        <div class="particle" style="position: absolute; bottom: 40%; left: 35%; width: 5px; height: 5px; background: rgba(255,255,255,0.7); border-radius: 50%; animation: floatParticle 22s linear infinite 2s;"></div>
        <div class="particle" style="position: absolute; bottom: 25%; right: 8%; width: 3px; height: 3px; background: rgba(255,255,255,0.5); border-radius: 50%; animation: floatParticle 17s linear infinite 6s;"></div>
        
        <!-- Medium dots -->
        <div class="particle" style="position: absolute; top: 18%; left: 40%; width: 6px; height: 6px; background: rgba(255,255,255,0.4); border-radius: 50%; animation: floatParticle 23s linear infinite 1s;"></div>
        <div class="particle" style="position: absolute; top: 55%; right: 35%; width: 7px; height: 7px; background: rgba(255,255,255,0.45); border-radius: 50%; animation: floatParticle 25s linear infinite 3s;"></div>
        <div class="particle" style="position: absolute; bottom: 35%; left: 22%; width: 6px; height: 6px; background: rgba(255,255,255,0.4); border-radius: 50%; animation: floatParticle 21s linear infinite 4s;"></div>
    </div>
    
    <div class="container position-relative" style="z-index: 2;">
        <!-- Title Section -->
        <div class="title-area text-center mb-5 wow fadeInUp" data-wow-delay="0.2s">
            <span class="sec-subtitle" style="color: rgba(255,255,255,0.95); font-size: 16px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; display: inline-block; margin-bottom: 15px;">
                {{ __('messages.ttt5') }}
            </span>
            <h2 class="sec-title" style="color: #ffffff; font-size: 42px; font-weight: 700; margin-bottom: 20px; text-shadow: 0 2px 15px rgba(0,0,0,0.15); line-height: 1.3;">
                {{ __('messages.title3') }}
            </h2>
            <div class="sec-line" style="width: 100px; height: 4px; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent); margin: 0 auto;"></div>
        </div>

        <!-- Stats Cards Grid -->
        <div class="row g-4 justify-content-center align-items-stretch">
            <!-- Card 1 - Trophy/Award Icon -->
            <div class="col-lg-3 col-md-6 d-flex wow fadeInUp" data-wow-delay="0.3s">
                <div class="stat-card-modern w-100" style="background: rgba(255,255,255,0.98); border-radius: 25px; overflow: hidden; box-shadow: 0 15px 45px rgba(0,0,0,0.2); transition: all 0.4s ease; position: relative; display: flex; flex-direction: column;">
                    <!-- Top Border Accent -->
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #58c0ef, #0e8296);"></div>
                    
                    <!-- Image with Overlay -->
                    <div class="card-image-wrapper" style="position: relative; height: 200px; overflow: hidden; flex-shrink: 0;">
                        <img src="{{asset('assets/img/service/product1.webp')}}" 
                             alt="Premier Producteur De Poissons" 
                             style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.3) 100%);"></div>
                        
                        <!-- Icon Circle - Visible and Clear -->
                        <div class="icon-circle" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 80px; height: 80px; background: rgba(255,255,255,0.95); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.3); border: 3px solid rgba(88,192,239,0.5); z-index: 2; transition: all 0.4s ease;">
                            <svg width="45" height="45" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 15C15.866 15 19 11.866 19 8V3H5V8C5 11.866 8.13401 15 12 15Z" fill="url(#grad1)" stroke="#0e8296" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 15V18" stroke="#0e8296" stroke-width="1.8" stroke-linecap="round"/>
                                <path d="M8 21H16" stroke="#0e8296" stroke-width="1.8" stroke-linecap="round"/>
                                <path d="M5 6H2V8C2 9.65685 3.34315 11 5 11V6Z" fill="#58c0ef" stroke="#0e8296" stroke-width="1.3"/>
                                <path d="M19 6H22V8C22 9.65685 20.6569 11 19 11V6Z" fill="#58c0ef" stroke="#0e8296" stroke-width="1.3"/>
                                <circle cx="12" cy="8" r="2.5" fill="#FFD700"/>
                                <defs>
                                    <linearGradient id="grad1" x1="5" y1="3" x2="19" y2="15">
                                        <stop offset="0%" stop-color="#58c0ef"/>
                                        <stop offset="100%" stop-color="#0e8296"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Card Content -->
                    <div class="card-content" style="padding: 30px 25px; text-align: center; flex-grow: 1; display: flex; flex-direction: column; justify-content: center;">
                        <h3 class="stat-number" style="color: #0e8296; font-size: 44px; font-weight: 800; margin-bottom: 12px; line-height: 1;">
                            1<sup style="font-size: 20px;">er</sup>
                        </h3>
                        <p class="stat-description" style="color: #555; font-size: 15px; line-height: 1.6; margin: 0; font-weight: 500;">
                            {{ __('messages.txt1') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 2 - Globe/World Icon -->
            <div class="col-lg-3 col-md-6 d-flex wow fadeInUp" data-wow-delay="0.4s">
                <div class="stat-card-modern w-100" style="background: rgba(255,255,255,0.98); border-radius: 25px; overflow: hidden; box-shadow: 0 15px 45px rgba(0,0,0,0.2); transition: all 0.4s ease; position: relative; display: flex; flex-direction: column;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #58c0ef, #0e8296);"></div>
                    
                    <div class="card-image-wrapper" style="position: relative; height: 200px; overflow: hidden; flex-shrink: 0;">
                        <img src="{{asset('assets/img/service/product2.webp')}}" 
                             alt="Production Exportée" 
                             style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.3) 100%);"></div>
                        
                        <div class="icon-circle" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 80px; height: 80px; background: rgba(255,255,255,0.95); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.3); border: 3px solid rgba(88,192,239,0.5); z-index: 2; transition: all 0.4s ease;">
                            <svg width="45" height="45" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="9" stroke="#0e8296" stroke-width="2" fill="url(#grad2)"/>
                                <path d="M12 3C12 3 9 7 9 12C9 17 12 21 12 21" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                <path d="M12 3C12 3 15 7 15 12C15 17 12 21 12 21" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                <path d="M3 12H21" stroke="white" stroke-width="2" stroke-linecap="round"/>
                                <path d="M5 8H19" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M5 16H19" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                                <defs>
                                    <linearGradient id="grad2" x1="3" y1="3" x2="21" y2="21">
                                        <stop offset="0%" stop-color="#58c0ef"/>
                                        <stop offset="100%" stop-color="#0e8296"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="card-content" style="padding: 30px 25px; text-align: center; flex-grow: 1; display: flex; flex-direction: column; justify-content: center;">
                        <h3 class="stat-number" style="color: #0e8296; font-size: 44px; font-weight: 800; margin-bottom: 12px; line-height: 1;">
                            +85%
                        </h3>
                        <p class="stat-description" style="color: #555; font-size: 15px; line-height: 1.6; margin: 0; font-weight: 500;">
                            {{ __('messages.txt2') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 3 - Chart/Growth Icon -->
            <div class="col-lg-3 col-md-6 d-flex wow fadeInUp" data-wow-delay="0.5s">
                <div class="stat-card-modern w-100" style="background: rgba(255,255,255,0.98); border-radius: 25px; overflow: hidden; box-shadow: 0 15px 45px rgba(0,0,0,0.2); transition: all 0.4s ease; position: relative; display: flex; flex-direction: column;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #58c0ef, #0e8296);"></div>
                    
                    <div class="card-image-wrapper" style="position: relative; height: 200px; overflow: hidden; flex-shrink: 0;">
                        <img src="{{asset('assets/img/service/product3.webp')}}" 
                             alt="Chiffre d'affaires" 
                             style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.3) 100%);"></div>
                        
                        <div class="icon-circle" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 80px; height: 80px; background: rgba(255,255,255,0.95); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.3); border: 3px solid rgba(88,192,239,0.5); z-index: 2; transition: all 0.4s ease;">
                            <svg width="45" height="45" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 17L9 11L13 15L21 7" stroke="#0e8296" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M17 7H21V11" stroke="#0e8296" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="5" y="14" width="2" height="5" rx="1" fill="#58c0ef"/>
                                <rect x="11" y="11" width="2" height="8" rx="1" fill="#0e8296"/>
                                <rect x="17" y="8" width="2" height="11" rx="1" fill="#58c0ef"/>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="card-content" style="padding: 30px 25px; text-align: center; flex-grow: 1; display: flex; flex-direction: column; justify-content: center;">
                        <h3 class="stat-number" style="color: #0e8296; font-size: 44px; font-weight: 800; margin-bottom: 12px; line-height: 1;">
                            {{ __('messages.chiffreXX') }}
                        </h3>
                        <p class="stat-description" style="color: #555; font-size: 15px; line-height: 1.6; margin: 0; font-weight: 500;">
                            {{ __('messages.txt3') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Card 4 - Users/Team Icon -->
            <div class="col-lg-3 col-md-6 d-flex wow fadeInUp" data-wow-delay="0.6s">
                <div class="stat-card-modern w-100" style="background: rgba(255,255,255,0.98); border-radius: 25px; overflow: hidden; box-shadow: 0 15px 45px rgba(0,0,0,0.2); transition: all 0.4s ease; position: relative; display: flex; flex-direction: column;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #58c0ef, #0e8296);"></div>
                    
                    <div class="card-image-wrapper" style="position: relative; height: 200px; overflow: hidden; flex-shrink: 0;">
                        <img src="{{asset('assets/img/service/chiffre2.webp')}}" 
                             alt="Personnes dépendent du secteur" 
                             style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.3) 100%);"></div>
                        
                        <div class="icon-circle" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 80px; height: 80px; background: rgba(255,255,255,0.95); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.3); border: 3px solid rgba(88,192,239,0.5); z-index: 2; transition: all 0.4s ease;">
                            <svg width="45" height="45" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="9" cy="7" r="3" stroke="#0e8296" stroke-width="2" fill="#58c0ef"/>
                                <path d="M3 20C3 16.6863 5.68629 14 9 14C12.3137 14 15 16.6863 15 20" stroke="#0e8296" stroke-width="2" stroke-linecap="round"/>
                                <circle cx="17" cy="8" r="2.5" stroke="#0e8296" stroke-width="1.8" fill="#58c0ef" opacity="0.7"/>
                                <path d="M15 20C15 17.7909 16.7909 16 19 16C21.2091 16 23 17.7909 23 20" stroke="#0e8296" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="card-content" style="padding: 30px 25px; text-align: center; flex-grow: 1; display: flex; flex-direction: column; justify-content: center;">
                        <h3 class="stat-number" style="color: #0e8296; font-size: 44px; font-weight: 800; margin-bottom: 12px; line-height: 1;">
                            {{ __('messages.3millions') }}
                        </h3>
                        <p class="stat-description" style="color: #555; font-size: 15px; line-height: 1.6; margin: 0; font-weight: 500;">
                            {{ __('messages.txt4') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Wave Bottom Border -->
    <div style="position: absolute; bottom: 0; left: 0; width: 100%; overflow: hidden; line-height: 0; transform: rotate(180deg);">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none" style="position: relative; display: block; width: calc(100% + 1.3px); height: 80px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" style="fill: #ffffff;"></path>
        </svg>
    </div>
</section>


<section class="bg-white about-layout2 space position-relative overflow-hidden">
    <div class="container">
        <div class="row gx-60 align-items-center">
            <div class="col-lg-6">
                <div class="picture-box1">
                    <div class="img-1">
                        <img src="{{asset('assets/img/about/des intervenants.webp')}}" alt="intervention de Monsieur le Ministre et du president de la fenip">
                    </div>
                    <div class="img-2">
                        <div class="position-relative">
                            <img src="{{asset('assets/img/about/about-img-shep1.webp')}}" alt="about shep">
                            <div class="about-content">
                                <h2 class="shep-title">{{ __('messages.+30Key') }}</h2>
                                <p class="shep-text">{{ __('messages.Panelists') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <!-- Title Area - CENTERED -->
                <div class="title-area mb-30 text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
                    <span class="sec-subtitle">{{ __('messages.titlepart4') }}</span>
                    <h2 class="sec-title">{{ __('messages.title4') }}</h2>
                    <div class="sec-line" style="margin: 0 auto;"></div>
                </div>
                
                <!-- Text - JUSTIFIED -->
                <p class="explore-text" style="text-align: justify; text-justify: inter-word;">
                    {{ __('messages.text4') }}
                </p>
                
                <!-- List - JUSTIFIED -->
                <div class="explore-list1" style="text-align: justify;">
                    <ul class="list-unstyled">
                        <li><img src="{{asset('assets/img/icon/about-icon.svg')}}" alt="icon">{{ __('messages.list1') }}</li>
                        <li><img src="{{asset('assets/img/icon/about-icon.svg')}}" alt="icon">{{ __('messages.list2') }}</li>
                    </ul>
                    <ul class="list-unstyled">
                        <li><img src="{{asset('assets/img/icon/about-icon.svg')}}" alt="icon">{{ __('messages.list3') }}</li>
                        <li class="message_list4"><img src="{{asset('assets/img/icon/about-icon.svg')}}" alt="icon">{{ __('messages.list4') }}</li>
                    </ul>
                </div>
                
                <!-- Button - CENTERED -->
                <div class="text-center mt-4">
                    <a href="{{route('programme')}}" class="vs-btn">{{ __('messages.programme') }}<i class="far fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="shape-mockup about-shape jump-img d-xxl-block">
        <img src="{{asset('assets/img/explore/about-shep-4.webp')}}" alt="works shape">
    </div>
</section>
     
<section class="space position-relative counter" data-bg-src="{{asset('assets/img/bg/counter-bg3.png')}}">
<div class="vs-container2">
<div class="container">
<div class="row g-5 justify-content-center">
<div class="col-md-2">
<div class="media-style3">
<div class="media-icon">
<div class="icon">
<img src="{{asset('assets/img/icon/counter-icon1.webp')}}" width="55px" alt="icon">
</div>
</div>
<div class="media-counter">
<h2 class="media-title counter-number" data-count="30">00</h2>
<p class="media-text">{{ __('messages.count1') }} </p>
</div>     
</div>
</div>
                    <div class="col-lg-auto col-md-2">
                        <div class="media-style3">
                            <div class="media-icon">
                                <div class="icon">
                                    <img src="{{asset('assets/img/icon/counter-icon2.webp')}}" width="55px" alt="icon">
                                </div>
                            </div>
                            <div class="media-counter">
                                <h2 class="media-title counter-number" data-count="100">00</h2>
                                <p class="media-text"> {{ __('messages.count2') }}</p>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-lg-auto col-md-2">
                        <div class="media-style3">
                            <div class="media-icon">
                                <div class="icon">
                                    <img src="{{asset('assets/img/icon/counter-icon3.webp')}}" width="55px" alt="icon">
                                </div>
                            </div>
                            <div class="media-counter">
                                <h2 class="media-title counter-number" data-count="3000">00</h2>
                                <p class="media-text">{{ __('messages.count3') }}</p>
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-lg-auto col-md-2">
                        <div class="media-style3">
                            <div class="media-icon">
                                <div class="icon">
                                    <img src="{{asset('assets/img/icon/counter-icon4.webp')}}" width="55px" alt="icon">
                                </div>
                            </div>
                            <div class="media-counter">
                                <h2 class="media-title counter-number" data-count="50">00</h2>
                                <p class="media-text">{{ __('messages.count4') }} </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-auto col-md-2">
                        <div class="media-style3">
                            <div class="media-icon">
                                <div class="icon">
                                    <img src="{{asset('assets/img/icon/counter-icon5.webp')}}" width="55px" alt="icon">
                                </div>
                            </div>
                            <div class="media-counter">
                                <h2 class="media-title counter-number" data-count="15">00</h2>
                                <p class="media-text">{{ __('messages.count5') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<section class="stats-cards-section space position-relative overflow-hidden" style="background: #f8f9fa; padding: 80px 0; margin-top: 80px;">
    <!-- Decorative Shape -->
    <div class="shape-mockup service-shape jump-img d-xxl-block" style="position: absolute; top: 0; right: 0; opacity: 0.1;">
        <img src="{{asset('assets/img/bg/service-shape1.png')}}" alt="explore shape">
    </div>
    
    <div class="container position-relative" style="z-index: 2;">
        <!-- Title Section -->
        <div class="title-area text-center mb-5 wow fadeInUp" data-wow-delay="0.3s">
            <span class="sec-subtitle" style="color: #58c0ef; font-size: 16px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; display: inline-block; margin-bottom: 15px;">
                {{ __('messages.title1chiffre') }}
            </span>
            <h2 class="sec-title" style="color: #1a1a2e; font-size: 38px; font-weight: 700; margin-bottom: 20px; line-height: 1.3; max-width: 900px; margin-left: auto; margin-right: auto;">
                {{ __('messages.title1chiffre2') }}
            </h2>
            <div class="sec-line" style="width: 100px; height: 4px; background: linear-gradient(90deg, transparent, #58c0ef, transparent); margin: 0 auto;"></div>
        </div>

        <!-- Swiper Slider Container -->
        <div class="swiper stats-swiper" style="padding: 40px 0 60px;">
            <div class="swiper-wrapper">
                <!-- Slide 1 - First 3 Cards -->
                <div class="swiper-slide">
                    <div class="row g-4">
                        <!-- Card 1 -->
                        <div class="col-md-4">
                            <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                                <div class="card-image-container" style="position: relative; height: 180px; overflow: hidden; flex-shrink: 0;">
                                    <img src="{{asset('assets/img/service/product3.webp')}}" alt="Exportations" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.4) 100%);"></div>
                                </div>
                                <div class="card-icon-wrapper" style="position: relative; height: 0;">
                                    <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                        <img src="{{asset('assets/img/icon/sr-1-1.svg')}}" alt="icon" style="width: 40px; height: 40px;">
                                    </div>
                                </div>
                                <div class="card-content" style="padding: 50px 20px 25px; text-align: center; flex-grow: 1;">
                                    <h3 style="color: #0e8296; font-size: 18px; font-weight: 700; margin-bottom: 10px; line-height: 1.3; min-height: 50px;">{{ __('messages.ttt6') }}</h3>
                                    <p style="color: #666; font-size: 14px; line-height: 1.5; margin: 0;">{{ __('messages.ttt7') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="col-md-4">
                            <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                                <div class="card-image-container" style="position: relative; height: 180px; overflow: hidden; flex-shrink: 0;">
                                    <img src="{{asset('assets/img/service/chiffre2.webp')}}" alt="Chiffre d'affaires" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.4) 100%);"></div>
                                </div>
                                <div class="card-icon-wrapper" style="position: relative; height: 0;">
                                    <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                        <img src="{{asset('assets/img/icon/sr-1-3.svg')}}" alt="icon" style="width: 40px; height: 40px;">
                                    </div>
                                </div>
                                <div class="card-content" style="padding: 50px 20px 25px; text-align: center; flex-grow: 1;">
                                    <h3 style="color: #0e8296; font-size: 18px; font-weight: 700; margin-bottom: 10px; line-height: 1.3; min-height: 50px;">$ +24 B</h3>
                                    <p style="color: #666; font-size: 14px; line-height: 1.5; margin: 0;">{{ __('messages.ttt8') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="col-md-4">
                            <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                                <div class="card-image-container" style="position: relative; height: 180px; overflow: hidden; flex-shrink: 0;">
                                    <img src="{{asset('assets/img/service/chiffre3.png')}}" alt="12.4 millions de tonnes" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.4) 100%);"></div>
                                </div>
                                <div class="card-icon-wrapper" style="position: relative; height: 0;">
                                    <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                        <img src="{{asset('assets/img/icon/sr-1-5.svg')}}" alt="icon" style="width: 40px; height: 40px;">
                                    </div>
                                </div>
                                <div class="card-content" style="padding: 50px 20px 25px; text-align: center; flex-grow: 1;">
                                    <h3 style="color: #0e8296; font-size: 18px; font-weight: 700; margin-bottom: 10px; line-height: 1.3; min-height: 50px;">{{ __('messages.ttt9') }}</h3>
                                    <p style="color: #666; font-size: 14px; line-height: 1.5; margin: 0;">{{ __('messages.ttt10') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 - Next 3 Cards -->
                <div class="swiper-slide">
                    <div class="row g-4">
                        <!-- Card 4 -->
                        <div class="col-md-4">
                            <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                                <div class="card-image-container" style="position: relative; height: 180px; overflow: hidden; flex-shrink: 0;">
                                    <img src="{{asset('assets/img/service/chiffre4.webp')}}" alt="Stats" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.4) 100%);"></div>
                                </div>
                                <div class="card-icon-wrapper" style="position: relative; height: 0;">
                                    <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                        <img src="{{asset('assets/img/icon/sr-1-6.svg')}}" alt="icon" style="width: 40px; height: 40px;">
                                    </div>
                                </div>
                                <div class="card-content" style="padding: 50px 20px 25px; text-align: center; flex-grow: 1;">
                                    <h3 style="color: #0e8296; font-size: 18px; font-weight: 700; margin-bottom: 10px; line-height: 1.3; min-height: 50px;">{{ __('messages.ttt11') }}</h3>
                                    <p style="color: #666; font-size: 14px; line-height: 1.5; margin: 0;">{{ __('messages.ttt12') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 5 -->
                        <div class="col-md-4">
                            <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                                <div class="card-image-container" style="position: relative; height: 180px; overflow: hidden; flex-shrink: 0;">
                                    <img src="{{asset('assets/img/service/chiffre5.webp')}}" alt="Stats" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.4) 100%);"></div>
                                </div>
                                <div class="card-icon-wrapper" style="position: relative; height: 0;">
                                    <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                        <img src="{{asset('assets/img/icon/sr-1-7.svg')}}" alt="icon" style="width: 40px; height: 40px;">
                                    </div>
                                </div>
                                <div class="card-content" style="padding: 50px 20px 25px; text-align: center; flex-grow: 1;">
                                    <h3 style="color: #0e8296; font-size: 18px; font-weight: 700; margin-bottom: 10px; line-height: 1.3; min-height: 50px;">{{ __('messages.textchiffre1') }}</h3>
                                    <p style="color: #666; font-size: 14px; line-height: 1.5; margin: 0;">{{ __('messages.textchiffre2') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 6 -->
                        <div class="col-md-4">
                            <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                                <div class="card-image-container" style="position: relative; height: 180px; overflow: hidden; flex-shrink: 0;">
                                    <img src="{{asset('assets/img/service/product3.webp')}}" alt="Stats" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.4) 100%);"></div>
                                </div>
                                <div class="card-icon-wrapper" style="position: relative; height: 0;">
                                    <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                        <img src="{{asset('assets/img/icon/sr-1-1.svg')}}" alt="icon" style="width: 40px; height: 40px;">
                                    </div>
                                </div>
                                <div class="card-content" style="padding: 50px 20px 25px; text-align: center; flex-grow: 1;">
                                    <h3 style="color: #0e8296; font-size: 18px; font-weight: 700; margin-bottom: 10px; line-height: 1.3; min-height: 50px;">Autre Stat</h3>
                                    <p style="color: #666; font-size: 14px; line-height: 1.5; margin: 0;">Description de la statistique</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pagination Only -->
            <div class="swiper-pagination" style="margin-top: 30px;"></div>
        </div>
    </div>
</section>


    <section class="bg-white space overflow-hidden">
    <div class="container">
        <div class="row gx-60 align-items-center">
            <div class="col-lg-6">
                <div class="picture-box1">
                    <div class="img-1">
                        <img src="{{asset('assets/img/about/des rencontres B2B.webp')}}" alt="des rencontres B2B a propos du secteur halieutique">
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <!-- Title Area - CENTERED -->
                <div class="title-area mb-30 text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
                    <span class="sec-subtitle">{{ __('messages.titlestand') }}</span>
                    <h2 class="sec-title">{{ __('messages.title5') }}</h2>
                    <div class="sec-line" style="margin: 0 auto;"></div>
                </div>
                
                <!-- Text - JUSTIFIED -->
                <p class="explore-text" style="text-align: justify; text-justify: inter-word;">
                    {{ __('messages.text5') }}      
                </p>
                
                <!-- List - JUSTIFIED -->
                <div class="explore-list" style="text-align: justify;">
                    <ul class="list-unstyled">
                        <li>{{ __('messages.list5_1') }}</li>
                        <li>{{ __('messages.list5_2') }}</li>
                        <li>{{ __('messages.list5_3') }}</li>
                        <li>{{ __('messages.list5_4') }}</li>
                    </ul>
                </div>
                
                <!-- Button - CENTERED -->
                <div class="text-center mt-4">
                    <a href="{{route('exibiteur')}}" class="vs-btn">{{ __('messages.exhibit') }}<i class="far fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

   
    <section class="newsletter-section py-5" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); position: relative; overflow: hidden;">
    <!-- Animated Background Elements -->
    <div style="position: absolute; top: -50%; left: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(197,151,100,0.1) 1px, transparent 1px); background-size: 50px 50px; animation: moveBackground 20s linear infinite;"></div>
    
    <div class="container position-relative" style="z-index: 2;">
        <div class="newsletter-wrapper" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border-radius: 20px; padding: 40px; border: 1px solid rgba(197,151,100,0.2); box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);">
            <div class="row align-items-center g-4">
                <!-- Left Side - Icon & Text -->
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-3">
                        <!-- Animated Icon -->
                        <div class="newsletter-icon" style="flex-shrink: 0;">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #084298 0%, #2196f3 100%); border-radius: 15px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 15px rgba(197,151,100,0.3); animation: pulse 2s ease-in-out infinite;">
                                <svg width="35" height="35" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4 4H20C21.1 4 22 4.9 22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6C2 4.9 2.9 4 4 4Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M22 6L12 13L2 6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- Text Content -->
                        <div>
                            <p class="newsletter-subtitle mb-2" style="color: #2196f3; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin: 0;">
                                {{ __('messages.Newsletter') }}
                            </p>
                            <h2 class="newsletter-title mb-0" style="color: #ffffff; font-size: 28px; font-weight: 700; line-height: 1.2;">
                                {{ __('messages.GetRegularUpdate') }}
                            </h2>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Form -->
                <div class="col-lg-7">
                    <form action="{{route('newsletter')}}" method="POST" class="newsletter-form">
                        @csrf
                        <div class="row g-3 align-items-center">
                            <div class="col-md-8">
                                <div class="input-wrapper" style="position: relative;">
                                    <input 
                                        type="email" 
                                        name="newsletter" 
                                        placeholder="Enter your email address...." 
                                        required
                                        style="width: 15rem; height: auto; padding: 16px 20px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(197,151,100,0.3); border-radius: 12px; color: #ffffff; font-size: 15px; transition: all 0.3s ease;"
                                        onfocus="this.style.background='rgba(255, 255, 255, 0.15)'; this.style.borderColor='#c59764';"
                                        onblur="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.borderColor='rgba(197,151,100,0.3)';"
                                    >
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button 
                                    type="submit" 
                                    class="subscribe-btn w-100"
                                    style="padding: 16px 32px; width: auto !important; background: linear-gradient(135deg, #084298 0%, #0dcaf0 100%); border: none; border-radius: 12px; color: #ffffffff; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(197,151,100,0.3);"
                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(197,151,100,0.4)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(197,151,100,0.3)';"
                                >
                                    {{ __('messages.Subscribe') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Decorative Elements -->
    <div style="position: absolute; top: 20px; right: 20px; width: 100px; height: 100px; background: radial-gradient(circle, rgba(197,151,100,0.2) 0%, transparent 70%); border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
    <div style="position: absolute; bottom: 30px; left: 30px; width: 80px; height: 80px; background: radial-gradient(circle, rgba(197,151,100,0.15) 0%, transparent 70%); border-radius: 50%; animation: float 8s ease-in-out infinite reverse;"></div>
</section>

<section class="participation-section bg-white space overflow-hidden mt-5">
    <div class="container">
        <div class="row gx-60 align-items-center">
            <!-- Pie Chart Column -->
            <div class="col-lg-6">
                <div class="chart-container" style="position: relative;">
                    <!-- Title Above Chart -->
                    <div class="text-center mb-4">
                        <span class="chart-subtitle" style="color: #58c0ef; font-size: 18px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">
                            {{ __('messages.participation') }}
                        </span>
                        <h3 class="chart-title mt-2" style="color: #1a1a2e; font-size: 32px; font-weight: 700;">
                            {{ __('messages.title6') }}
                        </h3>
                    </div>
                    
                    <!-- Interactive Pie Chart -->
                    <div class="pie-chart-wrapper" style="position: relative; max-width: 500px; margin: 0 auto;">
                        <svg id="pieChart" width="100%" height="100%" viewBox="0 0 400 400" style="transform: rotate(-90deg);">
                            <!-- Les segments seront générés par JavaScript -->
                        </svg>
                    </div>
                    
                    <!-- Center Info BELOW the Chart -->
                    <div class="chart-center text-center mt-4" style="padding: 20px;">
                        <div id="centerPercentage" style="font-size: 56px; font-weight: 800; color: #0e8296; transition: all 0.3s ease; line-height: 1;">
                            <span class="percentage-value">100</span>%
                        </div>
                        <p id="centerLabel" style="font-size: 18px; color: #666; margin-top: 10px; font-weight: 600;">Participants</p>
                    </div>
                </div>
            </div>
            
            <!-- Legend & Info Column -->
            <div class="col-lg-6">
                <div class="participants-info">
                    <div class="participants-list">
                        <ul class="list-unstyled" id="participantsList">
                            <li class="participant-item" data-segment="0" data-percentage="17" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #19458b; background: rgba(25, 69, 139, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#19458b" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex1') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #19458b; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">17%</span>
                                </div>
                            </li>
                            
                            <li class="participant-item" data-segment="1" data-percentage="6" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #008f68; background: rgba(0, 143, 104, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#008f68" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex2') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #008f68; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">6%</span>
                                </div>
                            </li>
                            
                            <li class="participant-item" data-segment="2" data-percentage="4" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #7d539d; background: rgba(125, 83, 157, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#7d539d" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex3') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #7d539d; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">4%</span>
                                </div>
                            </li>
                            
                            <li class="participant-item" data-segment="3" data-percentage="8" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #8cb3dc; background: rgba(140, 179, 220, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#8cb3dc" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex4') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #8cb3dc; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">8%</span>
                                </div>
                            </li>
                            
                            <li class="participant-item" data-segment="4" data-percentage="14" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #58c0ef; background: rgba(88, 192, 239, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#58c0ef" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex5') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #58c0ef; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">14%</span>
                                </div>
                            </li>
                            
                            <li class="participant-item" data-segment="5" data-percentage="12" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #0e8296; background: rgba(14, 130, 150, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#0e8296" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex6') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #0e8296; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">12%</span>
                                </div>
                            </li>
                            
                            <li class="participant-item" data-segment="6" data-percentage="4" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #537fc0; background: rgba(83, 127, 192, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#537fc0" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex7') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #537fc0; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">4%</span>
                                </div>
                            </li>
                            
                            <li class="participant-item" data-segment="7" data-percentage="10" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #6a84ac; background: rgba(106, 132, 172, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#6a84ac" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex8') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #6a84ac; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">10%</span>
                                </div>
                            </li>
                            
                            <li class="participant-item" data-segment="8" data-percentage="7" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #9c96c9; background: rgba(156, 150, 201, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#9c96c9" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex9') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #9c96c9; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">7%</span>
                                </div>
                            </li>
                            
                            <li class="participant-item" data-segment="9" data-percentage="10" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #364a9a; background: rgba(54, 74, 154, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#364a9a" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex10') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #364a9a; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">10%</span>
                                </div>
                            </li>
                            
                            <li class="participant-item" data-segment="10" data-percentage="8" style="padding: 15px; margin-bottom: 10px; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; border-left: 4px solid #8cb3dc; background: rgba(140, 179, 220, 0.05);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" viewBox="0 0 512 512">
                                            <path fill="#8cb3dc" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"/>
                                        </svg>
                                        <span style="color: #1a1a2e; font-weight: 500;">{{ __('messages.ex11') }}</span>
                                    </div>
                                    <span class="percentage-badge" style="background: #8cb3dc; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px; font-weight: 600;">8%</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{route('programme')}}" class="vs-btn" style="background: linear-gradient(135deg, #58c0ef 0%, #0e8296 100%); border: none; padding: 15px 35px; border-radius: 10px; color: white; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; transition: all 0.3s ease;">
                            {{ __('messages.programme') }}
                            <i class="far fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


    
    <section class="space-top mt-5">
        <div class="container">
            <div class="title-area text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
                <span class="sec-subtitle">{{ __('messages.ttt1') }}</span>
                <h2 class="sec-title">{{ __('messages.ttt2') }}</</h2>
                <div class="sec-line"></div>
            </div>

            <div class="row vs-carousel" data-arrows="true" data-wow-delay="0.4s" data-slide-show="3"
            data-lg-slide-show="2" data-md-slide-show="2" data-center-mode="true" data-xl-center-mode="true"
            data-ml-center-mode="true" data-lg-center-mode="true" data-md-center-mode="true"
            data-sm-center-mode="true">
                <div class="col-lg-4 col-md-6">
                    <div class="vs-blog blog-style3">
                        <div class="blog-img" id="blog-img">
                            <img class="w-100" src="{{asset('assets/img/blog/la presse parle de nous 2m.webp')}}" alt="article de press sur le forum interational de l'industries halieutique au maroc le 15 mai a casablanca">
                            <div class="blog-meta2">
                                <span class="day">15</span> 
                                <span class="month">Mai 2024</span> 
                            </div>
                        </div>
                       <div class="blog-content">
                        <div class="blog-meta">
                            <a><i class="fas fa-user-circle"></i>2M</a>
                        </div>
                 
                        <a href="javascript:void(0);" class="link-btn" onclick="openInIframe('https:\/\/2m.ma/fr/news/Le-Forum-International-de-l-industrie-halieutique-au-Maroc-le-15-mai-%C3%A0-Casablanca--20240430')">Read More <i class="far fa-long-arrow-right"></i></a>
                       </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="vs-blog blog-style3">
                        <div class="blog-img" id="blog-img">
                            <img class="w-100" src="{{asset('assets/img/blog/la presse parle de nous martime news.webp')}}" width="85px" alt="article de press sur le forum interational de l'industries halieutique au maroc le 15 mai a casablanca">
                            <div class="blog-meta2">
                                <span class="day">15</span> 
                                <span class="month">Mai 2024</span> 
                            </div>
                        </div>
                       <div class="blog-content">
                        <div class="blog-meta">
                            <a ><i class="fas fa-user-circle"></i>Maritime News</a>
                        </div>
                        <a href="javascript:void(0);" class="link-btn" onclick="openInIframe('https:\/\/maritimenews.ma/peche/12089-le-forum-international-de-l-industrie-halieutique-au-maroc-le-15-mai-a-casablanca')">Read More <i class="far fa-long-arrow-right"></i></a>
                       </div>
                    </div>
                </div>
        
                <div class="col-lg-4 col-md-6">
                    <div class="vs-blog blog-style3">
                        <div class="blog-img" id="blog-img">
                            <img class="w-100" src="{{asset('assets/img/blog/la presse parle de nous lesEco.webp')}}" alt="forum international de l'industrie halieutique: sadiki applle a un engagement durable">
                            <div class="blog-meta2">
                                <span class="day">15</span> 
                                <span class="month">Mai 2024</span> 
                            </div>
                        </div>
                       <div class="blog-content">
                        <div class="blog-meta">
                            <a ><i class="fas fa-user-circle"></i>LesEco</a>
                        </div>
                  
                        <a href="javascript:void(0);" class="link-btn" onclick="openInIframe('https:\/\/leseco.ma/maroc/forum-international-de-lindustrie-halieutique-sadiki-appelle-a-un-engagement-durable.html')">Read More <i class="far fa-long-arrow-right"></i></a>
                       </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="vs-blog blog-style3">
                        <div class="blog-img" id="blog-img">
                            <img class="w-100" src="{{asset('assets/img/blog/la presse parle de nous linformation.webp')}}" alt="Casablanca : Coup d'envoi de la 3ème édition du Forum International de l'Industrie Halieutique au Maroc">
                            <div class="blog-meta2">
                                <span class="day">15</span> 
                                <span class="month">Mai 2024</span> 
                            </div>
                        </div>
                       <div class="blog-content">
                        <div class="blog-meta">
                            <a ><i class="fas fa-user-circle"></i>linformation</a>
                        </div>
                     
                        <a href="javascript:void(0);" class="link-btn" onclick="openInIframe('https:\/\/linformation.ma/news/finance-economie/casablanca-coup-d-envoi-de-la-3eme-edition-du-forum-international-de-l-industrie-halieutique-au-maroc/49478')">Read More <i class="far fa-long-arrow-right"></i></a>
                       </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="vs-blog blog-style3">
                        <div class="blog-img" id="blog-img">
                            <img class="w-100" src="{{asset('assets/img/blog/la presse parle de nous maroc presse.webp')}}" alt="3ème édition du Forum International de l’Industrie Halieutique au Maroc : trois entreprises primées">
                            <div class="blog-meta2">
                                <span class="day">15</span> 
                                <span class="month">Mai 2024</span> 
                            </div>
                        </div>
                       <div class="blog-content">
                        <div class="blog-meta">
                            <a ><i class="fas fa-user-circle"></i>Maroc Presse</a>
                        </div>
                     
                        <a href="javascript:void(0);" class="link-btn" onclick="openInIframe('https:\/\/aumaroc.org/3eme-edition-du-forum-international-de-lindustrie-halieutique-au-maroc-trois-entreprises-primees-2/')">Read More <i class="far fa-long-arrow-right"></i></a>
                       </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="vs-blog blog-style3">
                        <div class="blog-img" id="blog-img">
                            <img class="w-100" src="{{asset('assets/img/blog/la presse parle de nous lopinion.webp')}}" alt="Forum international de l’industrie halieutique : La FENIP appelle à des assises nationales">
                            <div class="blog-meta2">
                                <span class="day">15</span> 
                                <span class="month">Mai 2024</span> 
                            </div>
                        </div>
                       <div class="blog-content">
                        <div class="blog-meta">
                            <a ><i class="fas fa-user-circle"></i>Lopinion</a>
                        </div>
                    
                        <a href="javascript:void(0);" class="link-btn" onclick="openInIframe('https:\/\/lopinion.ma/Forum-international-de-l-industrie-halieutique-La-FENIP-appelle-a-des-assises-nationales_a54124.html')">Read More <i class="far fa-long-arrow-right"></i></a>
                       </div>
                    </div>
                </div>
            
                <div class="col-lg-4 col-md-6">
                    <div class="vs-blog blog-style3">
                        <div class="blog-img" id="blog-img">
                            <img class="w-100" src="{{asset('assets/img/blog/la presse parle de nous mpm.webp')}}" alt="Blog Img">
                            <div class="blog-meta2">
                                <span class="day">15</span> 
                                <span class="month">Mai 2024</span> 
                            </div>
                        </div>
                       <div class="blog-content">
                        <div class="blog-meta">
                            <a ><i class="fas fa-user-circle"></i>MPM</a>
                        </div>
                    
                        <a href="javascript:void(0);" class="link-btn" onclick="openInIframe('http:\/\/www.mpm.gov.ma/wps/portal/PortaIl-MPM/ACCUEIL/AlaUne.MPM.GOV.MA/!ut/p/b1/vZLJkqpAEEW_pT_AoAApcAkyiBQOKOOGAFtLqCoGaRn8-tZFL97C15sXL3OTGXEybtwbySVcxCVV1hc4-yrqKqOvPYEpMC20FQAEIPAkYMu6z3vbjQgE-QnEL-BNqeDPe2Vn8MD2DCVAc-05SVzIRWYsIr12saFq6dWbK0ar-RNM6yagQ5n0Q4eKPK1k3m0qfW25YQePjjZbsBWbCHPoYqKGtZzI2r9BUzvaY1XvPsPmXLQ6EpZk-trT-NaSkaeJK9efbW_aUePAqxrYqzO5EeZBFDw2WxvhPOWLWSrur6E2O1WlB0-XvB631YFdN2mpD0iUZPzx4_m9qV8yC7nk77HAH-B9rJtVzc5c_MTkt1KiwB25CMzTQzk19oM8vPKxfxyPgduVqsA__PGIXc_EGTTr3EpubTPWzNJIZjWEWW2cw3sMnQJrt7upS7-I2fx_FBPBPxVbcwmmdf7892AVD6PRuVh3l7M9znqck_6Q92C1UnNxsNiI5qSf0q-GWIcoHRe-AMSlttzOpauEoq2v3o3ufp7vw-Zk2JlVRDXAnkOd4CKWOrxA7YScTEgkWsZTubFsZUh9F-0ODE0kFA0FU8kLDw2jypXeOirI_ni3pjZRuotd52wZZWgnCxVUyWB35v6Da5jfI-gpm8urXfUbZM7eew!!/dl4/d5/L2dBISEvZ0FBIS9nQSEh/')">Read More <i class="far fa-long-arrow-right"></i></a>
                       </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="vs-blog blog-style3">
                        <div class="blog-img" id="blog-img">
                            <img class="w-100" src="{{asset('assets/img/blog/la presse parle de nous mapphoto.webp')}}" alt="Ouverture de la 3ème édition du Forum International de l’Industrie Halieutique au Maroc">
                            <div class="blog-meta2">
                                <span class="day">15</span> 
                                <span class="month">Mai 2024</span> 
                            </div>
                        </div>
                       <div class="blog-content">
                        <div class="blog-meta">
                            <a ><i class="fas fa-user-circle"></i>Mapphoto</a>
                        </div>
                  
                        <a href="javascript:void(0);" class="link-btn" onclick="openInIframe('https:\/\/www.mapphoto.ma/en/produit/ouverture-de-la-3eme-edition-du-forum-international-de-lindustrie-halieutique-au-maroc-1-10/')">Read More <i class="far fa-long-arrow-right"></i></a>
                       </div>
                    </div>
                </div>
           
            </div>
        </div>
    </section> 

    
    <section class=" space service-layout3 overflow-hidden position-relative">
    <div class="container">
        <div class="title-area text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
            <span class="sec-subtitle">{{ __('messages.ttt3') }}</</span>
            <h2 class="sec-title">{{ __('messages.ttt4') }}</</h2>
            <div class="sec-line"></div>
        </div>
        <div class="row vs-carousel" data-slide-show="4" data-lg-slide-show="3"
            data-md-slide-show="2" data-center-mode="true" data-xl-center-mode="true" data-ml-center-mode="true"
            data-lg-center-mode="true" data-md-center-mode="true" data-sm-center-mode="true"
            data-xs-center-mode="true" data-arrows="true" data-dots="false">
            
            <div class="col-4">
                <div class="service-style3">
                    <video class="service-video" controls>
                        <source src="{{asset('assets/video/video1.mp4')}}" type="video/mp4">
                    </video>
                </div>
            </div>

            <div class="col-auto">
                <div class="service-style3">
                    <video class="service-video" controls>
                        <source src="{{asset('assets/video/video2.mp4')}}" type="video/mp4">
                    </video>
                </div>
            </div>
            <div class="col-auto">
                <div class="service-style3">
                    <video class="service-video" controls>
                        <source src="{{asset('assets/video/video3.mp4')}}" type="video/mp4">
                    </video>
                </div>
            </div>
            <div class="col-auto">
                <div class="service-style3">
                    <video class="service-video" controls>
                        <source src="{{asset('assets/video/video4.mp4')}}" type="video/mp4">
                    </video>
                </div>
            </div>
            <div class="col-auto">
                <div class="service-style3">
                    <video class="service-video" controls>
                        <source src="{{asset('assets/video/video5.mp4')}}" type="video/mp4">
                    </video>
                </div>
            </div>
            <div class="col-auto">
                <div class="service-style3">
                    <video class="service-video" controls>
                        <source src="{{asset('assets/video/video6.mp4')}}" type="video/mp4">
                    </video>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Swiper JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const data = [
        { percentage: 17, color: '#19458b', label: '{{ __("messages.ex1") }}' },
        { percentage: 6, color: '#008f68', label: '{{ __("messages.ex2") }}' },
        { percentage: 4, color: '#7d539d', label: '{{ __("messages.ex3") }}' },
        { percentage: 8, color: '#8cb3dc', label: '{{ __("messages.ex4") }}' },
        { percentage: 14, color: '#58c0ef', label: '{{ __("messages.ex5") }}' },
        { percentage: 12, color: '#0e8296', label: '{{ __("messages.ex6") }}' },
        { percentage: 4, color: '#537fc0', label: '{{ __("messages.ex7") }}' },
        { percentage: 10, color: '#6a84ac', label: '{{ __("messages.ex8") }}' },
        { percentage: 7, color: '#9c96c9', label: '{{ __("messages.ex9") }}' },
        { percentage: 10, color: '#364a9a', label: '{{ __("messages.ex10") }}' },
        { percentage: 8, color: '#8cb3dc', label: '{{ __("messages.ex11") }}' }
    ];
    
    const svg = document.getElementById('pieChart');
    const centerPercentage = document.querySelector('.percentage-value');
    const centerLabel = document.getElementById('centerLabel');
    const participantItems = document.querySelectorAll('.participant-item');
    
    let currentAngle = 0;
    const radius = 150;
    const centerX = 200;
    const centerY = 200;
    
    // Create pie chart segments
    data.forEach((item, index) => {
        const angle = (item.percentage / 100) * 360;
        const path = createSegment(centerX, centerY, radius, currentAngle, currentAngle + angle, item.color, index);
        svg.appendChild(path);
        currentAngle += angle;
    });
    
    function createSegment(cx, cy, r, startAngle, endAngle, color, index) {
        const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        
        const start = polarToCartesian(cx, cy, r, endAngle);
        const end = polarToCartesian(cx, cy, r, startAngle);
        const largeArcFlag = endAngle - startAngle <= 180 ? '0' : '1';
        
        const d = [
            'M', cx, cy,
            'L', start.x, start.y,
            'A', r, r, 0, largeArcFlag, 0, end.x, end.y,
            'Z'
        ].join(' ');
        
        path.setAttribute('d', d);
        path.setAttribute('fill', color);
        path.setAttribute('stroke', 'white');
        path.setAttribute('stroke-width', '2');
        path.setAttribute('data-index', index);
        path.style.cursor = 'pointer';
        path.style.transition = 'all 0.3s ease';
        path.style.transformOrigin = `${cx}px ${cy}px`;
        
        // Hover effect on segment
        path.addEventListener('mouseenter', function() {
            this.style.opacity = '0.8';
            this.style.transform = 'scale(1.05)';
            highlightItem(index);
        });
        
        path.addEventListener('mouseleave', function() {
            this.style.opacity = '1';
            this.style.transform = 'scale(1)';
            resetHighlight();
        });
        
        path.addEventListener('click', function() {
            highlightItem(index);
        });
        
        return path;
    }
    
    function polarToCartesian(cx, cy, r, angle) {
        const angleInRadians = (angle - 90) * Math.PI / 180;
        return {
            x: cx + (r * Math.cos(angleInRadians)),
            y: cy + (r * Math.sin(angleInRadians))
        };
    }
    
    function highlightItem(index) {
        participantItems.forEach((item, i) => {
            if (i === index) {
                item.classList.add('active');
                centerPercentage.textContent = data[index].percentage;
                centerLabel.textContent = data[index].label;
            } else {
                item.classList.remove('active');
            }
        });
    }
    
    function resetHighlight() {
        participantItems.forEach(item => item.classList.remove('active'));
        centerPercentage.textContent = '100';
        centerLabel.textContent = 'Participants';
    }
    
    // Add click events to list items
    participantItems.forEach((item, index) => {
        item.addEventListener('click', function() {
            highlightItem(index);
            
            // Highlight corresponding pie segment
            const segments = svg.querySelectorAll('path');
            segments.forEach((seg, i) => {
                if (i === index) {
                    seg.style.opacity = '0.8';
                    seg.style.transform = 'scale(1.05)';
                } else {
                    seg.style.opacity = '1';
                    seg.style.transform = 'scale(1)';
                }
            });
        });
    });
});


// Optional: Add hover effect to main image
document.addEventListener('DOMContentLoaded', function() {
    const imageWrapper = document.querySelector('.image-wrapper');
    if (imageWrapper) {
        imageWrapper.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 20px 50px rgba(0,0,0,0.2)';
        });
        
        imageWrapper.addEventListener('mouseleave', function() {
            this.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
        });
    }
});

// hero_video

document.addEventListener('DOMContentLoaded', function() {
    const video = document.getElementById('heroVideo');
    const toggleBtn = document.getElementById('videoToggle');
    const playIcon = document.getElementById('playIcon');
    const pauseIcon = document.getElementById('pauseIcon');
    
    // Video Control Toggle
    if (toggleBtn && video) {
        toggleBtn.addEventListener('click', function() {
            if (video.paused) {
                video.play();
                playIcon.style.display = 'none';
                pauseIcon.style.display = 'block';
            } else {
                video.pause();
                playIcon.style.display = 'block';
                pauseIcon.style.display = 'none';
            }
        });
    }
    
    // Smooth Scroll for Scroll Indicator
    const scrollIndicator = document.querySelector('.scroll-indicator');
    if (scrollIndicator) {
        scrollIndicator.addEventListener('click', function() {
            window.scrollTo({
                top: window.innerHeight,
                behavior: 'smooth'
            });
        });
    }
    
    // Pause video when out of viewport (performance optimization)
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting && video) {
                video.pause();
            } else if (entry.isIntersecting && video) {
                video.play();
            }
        });
    }, { threshold: 0.5 });
    
    if (video) {
        observer.observe(video);
    }
});
    const video = document.getElementById('heroVideo');
    const toggleBtn = document.getElementById('videoToggle');
    const playIcon = document.getElementById('playIcon');
    const pauseIcon = document.getElementById('pauseIcon');
    
    // Video Control Toggle
    if (toggleBtn && video) {
        toggleBtn.addEventListener('click', function() {
            if (video.paused) {
                video.play();
                playIcon.style.display = 'none';
                pauseIcon.style.display = 'block';
            } else {
                video.pause();
                playIcon.style.display = 'block';
                pauseIcon.style.display = 'none';
            }
        });
    }
    
    // Smooth Scroll for Scroll Indicator
    const scrollIndicator = document.querySelector('.scroll-indicator');
    if (scrollIndicator) {
        scrollIndicator.addEventListener('click', function() {
            window.scrollTo({
                top: window.innerHeight,
                behavior: 'smooth'
            });
        });
    }
    
    // Pause video when out of viewport (performance optimization)
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting && video) {
                video.pause();
            } else if (entry.isIntersecting && video) {
                video.play();
            }
        });
    }, { threshold: 0.5 });
    
    if (video) {
        observer.observe(video);
    }

    // Initialize Swiper
document.addEventListener('DOMContentLoaded', function() {
    const statsSwiper = new Swiper('.stats-swiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        speed: 800,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
    });
});

</script>
    
  

@endsection
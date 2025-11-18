@extends('Layouts.master')

@section('description')
{{setting('site.description')}}
@endsection

@section('title')
{{setting('site.title')}}
@endsection

@section('content')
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
    
    <!-- Dark Overlay -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.6)); z-index: 2;"></div>
    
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
                    <p class="hero-subtitle wow fadeInUp" data-wow-delay="0.5s" style="color: rgba(255,255,255,0.95); font-size: 22px; margin-bottom: 50px; text-shadow: 0 2px 10px rgba(0,0,0,0.3); line-height: 1.6; max-width: 800px; margin-left: auto; margin-right: auto;">
                        {{ __('DAKHLA - 04 AU 06 FÉVRIER 2026') }}
                    </p>
                    
                    <!-- Simple Hero Buttons -->
                    <div class="hero-buttons-simple wow fadeInUp" data-wow-delay="0.7s">
                        <a href="{{route('exhibit')}}" class="hero-btn-simple exhibitor-btn-simple">
                            <span>{{ __('Exhibitor') }}</span>
                            <i class="far fa-arrow-right"></i>
                        </a>
                        
                        <a href="{{route('visiteur')}}" class="hero-btn-simple visitor-btn-simple">
                            <span>{{ __('Visitor') }}</span>
                            <i class="far fa-arrow-right"></i>
                        </a>
                    </div>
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
</section>

<!-- Sponsors Slider Section -->
<section class="sponsors-slider-section py-5" style="background: #fff; border-top: 1px solid #e9ecef; border-bottom: 1px solid #e9ecef;">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center mb-4 wow fadeInUp" data-wow-delay="0.3s">
                    <h3 class="sponsors-title" style="font-size: 28px; font-weight: 700; color: #1a1a2e; margin-bottom: 10px;">
                        {{ __('Our Official Partners') }}
                    </h3>
                    <div class="sec-line" style="width: 80px; height: 3px; background: linear-gradient(90deg, #00a8e8 0%, #0077b6 100%); margin: 0 auto; border-radius: 2px;"></div>
                </div>
            </div>
        </div>
        
        <!-- Sponsors Slider -->
        <div class="sponsors-slider wow fadeInUp" data-wow-delay="0.5s">
            <div class="sponsor-slide">
                <img src="{{asset('assets/img/sponsors/sponsor1.png')}}" alt="Sponsor 1">
            </div>
            <div class="sponsor-slide">
                <img src="{{asset('assets/img/sponsors/sponsor2.png')}}" alt="Sponsor 2">
            </div>
            <div class="sponsor-slide">
                <img src="{{asset('assets/img/sponsors/sponsor3.png')}}" alt="Sponsor 3">
            </div>
            <div class="sponsor-slide">
                <img src="{{asset('assets/img/sponsors/sponsor4.png')}}" alt="Sponsor 4">
            </div>
            <div class="sponsor-slide">
                <img src="{{asset('assets/img/sponsors/sponsor5.png')}}" alt="Sponsor 5">
            </div>
            <div class="sponsor-slide">
                <img src="{{asset('assets/img/sponsors/sponsor6.png')}}" alt="Sponsor 6">
            </div>
            <div class="sponsor-slide">
                <img src="{{asset('assets/img/sponsors/sponsor7.png')}}" alt="Sponsor 7">
            </div>
            <div class="sponsor-slide">
                <img src="{{asset('assets/img/sponsors/sponsor8.png')}}" alt="Sponsor 8">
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
                        <div class="image-wrapper" style="position: relative; border-radius: 20px; margin-top:0rem; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease;">
                            <img src="{{asset('assets/img/about/image_minster.webp')}}" 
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
                    <div class="main-image-wrapper" style="position: relative; margin-top: -10rem; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.15);">
                        <img src="{{asset('assets/img/about/Monsieur Mohamed Sadiki.webp')}}" 
                             alt="Ministre de l'Agriculture, de la Pêche maritime du Développement rural et des Eaux et Forêts" 
                             class="w-100" 
                             style="display: block;">
                        
                        <!-- Gradient Overlay -->
                        <div style="position: absolute; bottom: 0; left: 0; width: 100%; height: 50%; background: linear-gradient(to top, rgba(26,26,46,0.8) 0%, transparent 100%);"></div>
                    </div>
                    
                    <!-- Badge Overlay -->
                    <div class="badge-overlay" style="position: absolute; bottom: -9rem; right: -3rem; border-radius: 20px; padding: 30px 40px; box-shadow: 0 10px 30px rgba(14,130,150,0.4); min-width: 250px; z-index: 3; overflow: hidden;">
    <!-- Background Image -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;">
        <img src="{{asset('assets/img/about/about-img-shep2.webp')}}" 
             alt="background" 
             style="width: 100%; height: 100%; object-fit: cover; opacity: 0.95;">
        <!-- Gradient Overlay pour améliorer la lisibilité -->
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(14,130,150,0.85) 0%, rgba(88,192,239,0.85) 100%);"></div>
    </div>
    
    <div class="badge-content text-center" style="position: relative; z-index: 2;">
        <!-- Decorative Element -->
        <div style="position: absolute; top: -15px; left: 50%; transform: translateX(-50%); width: 60px; height: 4px; background: rgba(255,255,255,0.4); border-radius: 2px;"></div>
        
        <h2 class="badge-number" style="color: #ffffff; font-size: 48px; font-weight: 800; margin: 0 0 10px 0; line-height: 1; text-shadow: 0 2px 10px rgba(0,0,0,0.3);">
            +15
        </h2>
        <p class="badge-title" style="color: #ffffff; font-size: 18px; font-weight: 700; margin: 0 0 5px 0; text-transform: uppercase; letter-spacing: 1px; text-shadow: 0 2px 8px rgba(0,0,0,0.2);">
            {{ __('messages.great') }}
        </p>
        <p class="badge-subtitle" style="color: rgba(255,255,255,0.95); font-size: 14px; margin: 0; font-weight: 500; text-shadow: 0 1px 5px rgba(0,0,0,0.2);">
            {{ __('messages.CONFERENCES') }}
        </p>
        
        <!-- Decorative Bottom Element -->
        <div style="position: absolute; bottom: -15px; left: 50%; transform: translateX(-50%); width: 40px; height: 4px; background: rgba(255,255,255,0.4); border-radius: 2px;"></div>
    </div>
    
    <!-- Floating Particles -->
    <div style="position: absolute; top: 10px; right: 10px; width: 6px; height: 6px; background: rgba(255,255,255,0.7); border-radius: 50%; animation: float 3s ease-in-out infinite; z-index: 3;"></div>
    <div style="position: absolute; bottom: 20px; left: 15px; width: 4px; height: 4px; background: rgba(255,255,255,0.5); border-radius: 50%; animation: float 4s ease-in-out infinite reverse; z-index: 3;"></div>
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
            <!-- Left Side - Images Grid -->
            <div class="col-lg-6">
                <div class="images-grid-container" style="position: relative; padding: 20px;">
                    <!-- Main Grid -->
                    <div class="row g-3">
                        <!-- Image 1 - Large Top -->
                        <div class="col-12">
                            <div class="image-wrapper" style="position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15); transition: all 0.4s ease; height: 250px;">
                                <img src="{{asset('assets/img/about/des intervenants_01.webp')}}" 
                                     alt="intervention de Monsieur le Ministre et du president de la fenip" 
                                     style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                                <div class="image-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(14,130,150,0.6) 0%, transparent 50%); opacity: 0; transition: opacity 0.4s ease;"></div>
                            </div>
                        </div>
                        
                        <!-- Row with 2 images -->
                        <div class="col-6">
                            <div class="image-wrapper" style="position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15); transition: all 0.4s ease; height: 200px;">
                                <img src="{{asset('assets/img/about/des intervenants_02.webp')}}" 
                                     alt="intervention de Monsieur le Ministre et du president de la fenip" 
                                     style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                                <div class="image-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(14,130,150,0.6) 0%, transparent 50%); opacity: 0; transition: opacity 0.4s ease;"></div>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="image-wrapper" style="position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.15); transition: all 0.4s ease; height: 200px;">
                                <img src="{{asset('assets/img/about/des intervenants_03.webp')}}" 
                                     alt="intervention de Monsieur le Ministre et du president de la fenip" 
                                     style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                                <div class="image-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(14,130,150,0.6) 0%, transparent 50%); opacity: 0; transition: opacity 0.4s ease;"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Floating Badge -->
                    <div class="floating-badge" style="position: absolute; bottom: 11rem; right: 7rem; z-index: 10; border-radius: 20px; padding: 30px 45px; box-shadow: 0 15px 40px rgba(14,130,150,0.3); overflow: hidden; animation: float-badge 6s ease-in-out infinite;">
                        <!-- Background Image -->
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0;">
                            <img src="{{asset('assets/img/about/about-img-shep1.webp')}}" 
                                 alt="background brush" 
                                 style="width: 100%; height: 100%; object-fit: cover; opacity: 0.95;">
                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(14,130,150,0.9) 0%, rgba(88,192,239,0.9) 100%);"></div>
                        </div>
                        
                        <!-- Content -->
                        <div class="about-content text-center" style="position: relative; z-index: 2;">
                            <h2 class="shep-title" style="color: #ffffff; font-size: 52px; font-weight: 900; margin: 0 0 8px 0; line-height: 1; text-shadow: 0 4px 15px rgba(0,0,0,0.3); font-family: 'Poppins', sans-serif; letter-spacing: -1px;">
                                {{ __('messages.+30Key') }}
                            </h2>
                            <p class="shep-text" style="color: #ffffff; font-size: 18px; font-weight: 700; margin: 0; text-transform: uppercase; letter-spacing: 2px; text-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                                {{ __('messages.Panelists') }}
                            </p>
                        </div>
                        
                        <!-- Decorative circles -->
                        <div style="position: absolute; top: 15px; right: 15px; width: 8px; height: 8px; background: rgba(255,255,255,0.6); border-radius: 50%; z-index: 3;"></div>
                        <div style="position: absolute; bottom: 20px; left: 18px; width: 6px; height: 6px; background: rgba(255,255,255,0.5); border-radius: 50%; z-index: 3;"></div>
                    </div>
                    
                    <!-- Decorative Elements -->
                    <div style="position: absolute; top: -20px; left: -20px; width: 100px; height: 100px; border: 3px solid rgba(88,192,239,0.2); border-radius: 50%; z-index: -1;"></div>
                    <div style="position: absolute; bottom: 60px; left: -30px; width: 60px; height: 60px; background: rgba(14,130,150,0.1); border-radius: 15px; transform: rotate(45deg); z-index: -1;"></div>
                </div>
            </div>
            
            <!-- Right Side - Content -->
            <div class="col-lg-6">
                <!-- Title Area - CENTERED -->
                <div class="title-area mb-30 text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
                    <span class="sec-subtitle" style="color: #58c0ef; font-size: 16px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px;">
                        {{ __('messages.titlepart4') }}
                    </span>
                    <h2 class="sec-title" style="color: #1a1a2e; font-size: 36px; font-weight: 700; margin: 15px 0 20px; line-height: 1.3;">
                        {{ __('messages.title4') }}
                    </h2>
                    <div class="sec-line" style="width: 100px; height: 4px; background: linear-gradient(90deg, transparent, #58c0ef, transparent); margin: 0 auto;"></div>
                </div>
                
                <!-- Text - JUSTIFIED -->
                <p class="explore-text" style="text-align: justify; text-justify: inter-word; color: #666; font-size: 15px; line-height: 1.8; margin-bottom: 25px;">
                    {{ __('messages.text4') }}
                </p>
                
                <!-- List - Modern Grid -->
                <div class="explore-list-modern" style="margin-bottom: 30px;">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="list-item" style="display: flex; align-items: flex-start; gap: 12px; padding: 15px; background: #f8f9fa; border-radius: 12px; border-left: 4px solid #58c0ef; transition: all 0.3s ease;">
                                <img src="{{asset('assets/img/icon/about-icon.svg')}}" alt="icon" style="width: 24px; height: 24px; flex-shrink: 0; margin-top: 2px;">
                                <span style="color: #1a1a2e; font-size: 14px; font-weight: 500; line-height: 1.6;">{{ __('messages.list1') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="list-item" style="display: flex; align-items: flex-start; gap: 12px; padding: 15px; background: #f8f9fa; border-radius: 12px; border-left: 4px solid #0e8296; transition: all 0.3s ease;">
                                <img src="{{asset('assets/img/icon/about-icon.svg')}}" alt="icon" style="width: 24px; height: 24px; flex-shrink: 0; margin-top: 2px;">
                                <span style="color: #1a1a2e; font-size: 14px; font-weight: 500; line-height: 1.6;">{{ __('messages.list2') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="list-item" style="display: flex; align-items: flex-start; gap: 12px; padding: 15px; background: #f8f9fa; border-radius: 12px; border-left: 4px solid #0e8296; transition: all 0.3s ease;">
                                <img src="{{asset('assets/img/icon/about-icon.svg')}}" alt="icon" style="width: 24px; height: 24px; flex-shrink: 0; margin-top: 2px;">
                                <span style="color: #1a1a2e; font-size: 14px; font-weight: 500; line-height: 1.6;">{{ __('messages.list3') }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="list-item" style="display: flex; align-items: flex-start; gap: 12px; padding: 15px; background: #f8f9fa; border-radius: 12px; border-left: 4px solid #58c0ef; transition: all 0.3s ease;">
                                <img src="{{asset('assets/img/icon/about-icon.svg')}}" alt="icon" style="width: 24px; height: 24px; flex-shrink: 0; margin-top: 2px;">
                                <span style="color: #1a1a2e; font-size: 14px; font-weight: 500; line-height: 1.6;">{{ __('messages.list4') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Button - CENTERED -->
                <div class="text-center">
                    <a href="{{route('programme')}}" class="vs-btn" style="background: linear-gradient(135deg, #58c0ef 0%, #0e8296 100%); border: none; padding: 15px 40px; border-radius: 10px; color: white; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; transition: all 0.3s ease; box-shadow: 0 8px 20px rgba(88,192,239,0.3);">
                        {{ __('messages.programme') }}
                        <i class="far fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="shape-mockup about-shape jump-img d-xxl-block" style="position: absolute; bottom: 0; right: 0; opacity: 0.1; z-index: 0;">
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
                                <h2 class="media-title counter-number" data-count="200">00</h2>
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
                                <h2 class="media-title counter-number" data-count="5000">00</h2>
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
                                <h2 class="media-title counter-number" data-count="60">00</h2>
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
                                <h2 class="media-title counter-number" data-count="20">00</h2>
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
        <div class="swiper stats-swiper" style="padding: 40px 10px 70px;">
            <div class="swiper-wrapper" style="align-items: stretch;">
                <!-- Card 1 - Exportations -->
                <div class="swiper-slide" style="height: auto;">
                    <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                        <div class="card-image-container" style="position: relative; height: 200px; overflow: hidden; flex-shrink: 0;">
                            <img src="{{asset('assets/img/service/product3.webp')}}" alt="Exportations" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.5) 100%);"></div>
                        </div>
                        <div class="card-icon-wrapper" style="position: relative; height: 0;">
                            <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 85px; height: 85px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                <img src="{{asset('assets/img/icon/sr-1-1.svg')}}" alt="icon" style="width: 42px; height: 42px;">
                            </div>
                        </div>
                        <div class="card-content" style="padding: 55px 20px 30px; text-align: center; flex-grow: 1; display: flex; flex-direction: column;">
                            <h3 style="color: #0e8296; font-size: 20px; font-weight: 700; margin-bottom: 12px; line-height: 1.3; height: 60px; display: flex; align-items: center; justify-content: center;">{{ __('messages.ttt6') }}</h3>
                            <p style="color: #666; font-size: 15px; line-height: 1.6; margin: 0; flex-grow: 1;">{{ __('messages.ttt7') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 - $ +24 B -->
                <div class="swiper-slide" style="height: auto;">
                    <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                        <div class="card-image-container" style="position: relative; height: 200px; overflow: hidden; flex-shrink: 0;">
                            <img src="{{asset('assets/img/service/chiffre2.webp')}}" alt="Chiffre d'affaires" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.5) 100%);"></div>
                        </div>
                        <div class="card-icon-wrapper" style="position: relative; height: 0;">
                            <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 85px; height: 85px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                <img src="{{asset('assets/img/icon/sr-1-3.svg')}}" alt="icon" style="width: 42px; height: 42px;">
                            </div>
                        </div>
                        <div class="card-content" style="padding: 55px 20px 30px; text-align: center; flex-grow: 1; display: flex; flex-direction: column;">
                            <h3 style="color: #0e8296; font-size: 20px; font-weight: 700; margin-bottom: 12px; line-height: 1.3; height: 60px; display: flex; align-items: center; justify-content: center;">$ +24 B</h3>
                            <p style="color: #666; font-size: 15px; line-height: 1.6; margin: 0; flex-grow: 1;">{{ __('messages.ttt8') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 - 12.4 millions de tonnes -->
                <div class="swiper-slide" style="height: auto;">
                    <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                        <div class="card-image-container" style="position: relative; height: 200px; overflow: hidden; flex-shrink: 0;">
                            <img src="{{asset('assets/img/service/chiffre3.png')}}" alt="12.4 millions de tonnes" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.5) 100%);"></div>
                        </div>
                        <div class="card-icon-wrapper" style="position: relative; height: 0;">
                            <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 85px; height: 85px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                <img src="{{asset('assets/img/icon/sr-1-5.svg')}}" alt="icon" style="width: 42px; height: 42px;">
                            </div>
                        </div>
                        <div class="card-content" style="padding: 55px 20px 30px; text-align: center; flex-grow: 1; display: flex; flex-direction: column;">
                            <h3 style="color: #0e8296; font-size: 20px; font-weight: 700; margin-bottom: 12px; line-height: 1.3; height: 60px; display: flex; align-items: center; justify-content: center;">{{ __('messages.ttt9') }}</h3>
                            <p style="color: #666; font-size: 15px; line-height: 1.6; margin: 0; flex-grow: 1;">{{ __('messages.ttt10') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="swiper-slide" style="height: auto;">
                    <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                        <div class="card-image-container" style="position: relative; height: 200px; overflow: hidden; flex-shrink: 0;">
                            <img src="{{asset('assets/img/service/chiffre4.webp')}}" alt="Stats" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.5) 100%);"></div>
                        </div>
                        <div class="card-icon-wrapper" style="position: relative; height: 0;">
                            <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 85px; height: 85px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                <img src="{{asset('assets/img/icon/sr-1-6.svg')}}" alt="icon" style="width: 42px; height: 42px;">
                            </div>
                        </div>
                        <div class="card-content" style="padding: 55px 20px 30px; text-align: center; flex-grow: 1; display: flex; flex-direction: column;">
                            <h3 style="color: #0e8296; font-size: 20px; font-weight: 700; margin-bottom: 12px; line-height: 1.3; height: 60px; display: flex; align-items: center; justify-content: center;">{{ __('messages.ttt11') }}</h3>
                            <p style="color: #666; font-size: 15px; line-height: 1.6; margin: 0; flex-grow: 1;">{{ __('messages.ttt12') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Card 5 -->
                <div class="swiper-slide" style="height: auto;">
                    <div class="stats-card-item" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: all 0.4s ease; height: 100%; display: flex; flex-direction: column;">
                        <div class="card-image-container" style="position: relative; height: 200px; overflow: hidden; flex-shrink: 0;">
                            <img src="{{asset('assets/img/service/chiffre5.webp')}}" alt="Stats" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, transparent 40%, rgba(0,0,0,0.5) 100%);"></div>
                        </div>
                        <div class="card-icon-wrapper" style="position: relative; height: 0;">
                            <div class="card-icon" style="position: absolute; top: -40px; left: 50%; transform: translateX(-50%); width: 85px; height: 85px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(0,0,0,0.15); z-index: 3; border: 4px solid #58c0ef; transition: all 0.4s ease;">
                                <img src="{{asset('assets/img/icon/sr-1-7.svg')}}" alt="icon" style="width: 42px; height: 42px;">
                            </div>
                        </div>
                        <div class="card-content" style="padding: 55px 20px 30px; text-align: center; flex-grow: 1; display: flex; flex-direction: column;">
                            <h3 style="color: #0e8296; font-size: 20px; font-weight: 700; margin-bottom: 12px; line-height: 1.3; height: 60px; display: flex; align-items: center; justify-content: center;">{{ __('messages.textchiffre1') }}</h3>
                            <p style="color: #666; font-size: 15px; line-height: 1.6; margin: 0; flex-grow: 1;">{{ __('messages.textchiffre2') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="swiper-pagination" style="margin-top: 40px;"></div>
        </div>
    </div>
</section>


<section class="bg-white space overflow-hidden">
    <div class="container">
        <div class="row gx-60 align-items-center">
            <div class="col-lg-6">
                <div class="exhibition-images-grid" style="position: relative; padding: 20px;">
                    <!-- Main Grid Layout -->
                    <div class="row g-3">
                        <!-- Top Image - Full Width -->
                        <div class="col-12">
                            <div class="image-box" style="position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.15); height: 280px; transition: all 0.4s ease;">
                                <img src="{{asset('assets/img/about/des rencontres B2B_01.webp')}}" 
                                     alt="des rencontres B2B a propos du secteur halieutique" 
                                     style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                                <div class="image-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(14,130,150,0.7) 0%, transparent 60%); opacity: 0; transition: opacity 0.4s ease;"></div>
                            </div>
                        </div>
                        
                        <!-- Bottom Two Images -->
                        <div class="col-6">
                            <div class="image-box" style="position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.15); height: 240px; transition: all 0.4s ease;">
                                <img src="{{asset('assets/img/about/des rencontres B2B_02.webp')}}" 
                                     alt="des rencontres B2B a propos du secteur halieutique" 
                                     style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                                <div class="image-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(14,130,150,0.7) 0%, transparent 60%); opacity: 0; transition: opacity 0.4s ease;"></div>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="image-box" style="position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.15); height: 240px; transition: all 0.4s ease;">
                                <img src="{{asset('assets/img/about/des rencontres B2B_03.webp')}}" 
                                     alt="des rencontres B2B a propos du secteur halieutique" 
                                     style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease;">
                                <div class="image-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(14,130,150,0.7) 0%, transparent 60%); opacity: 0; transition: opacity 0.4s ease;"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Decorative Elements -->
                    <div style="position: absolute; top: -25px; left: -25px; width: 120px; height: 120px; border: 4px solid rgba(88,192,239,0.2); border-radius: 50%; z-index: -1;"></div>
                    <div style="position: absolute; bottom: -20px; right: -20px; width: 80px; height: 80px; background: rgba(14,130,150,0.1); border-radius: 20px; transform: rotate(45deg); z-index: -1;"></div>
                    <div style="position: absolute; top: 50%; left: -30px; width: 60px; height: 60px; background: linear-gradient(135deg, rgba(88,192,239,0.15), transparent); border-radius: 15px; transform: rotate(30deg); z-index: -1;"></div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <!-- Title Area - CENTERED -->
                <div class="title-area mb-30 text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
                    <span class="sec-subtitle" style="color: #58c0ef; font-size: 16px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; display: inline-block; margin-bottom: 15px;">
                        {{ __('messages.titlestand') }}
                    </span>
                    <h2 class="sec-title" style="color: #1a1a2e; font-size: 36px; font-weight: 700; margin-bottom: 20px; line-height: 1.3;">
                        {{ __('messages.title5') }}
                    </h2>
                    <div class="sec-line" style="width: 100px; height: 4px; background: linear-gradient(90deg, transparent, #58c0ef, transparent); margin: 0 auto;"></div>
                </div>
                
                <!-- Text - JUSTIFIED -->
                <p class="explore-text" style="text-align: justify; text-justify: inter-word; color: #666; font-size: 15px; line-height: 1.8; margin-bottom: 25px;">
                    {{ __('messages.text5') }}      
                </p>
                
                <!-- List - Modern Style -->
                <div class="explore-list-modern" style="margin-bottom: 30px;">
                    <ul class="list-unstyled" style="display: grid; gap: 12px;">
                        <li style="display: flex; align-items: flex-start; gap: 12px; padding: 12px 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #58c0ef; transition: all 0.3s ease;">
                            <i class="fas fa-check-circle" style="color: #58c0ef; font-size: 18px; margin-top: 2px; flex-shrink: 0;"></i>
                            <span style="color: #1a1a2e; font-size: 14px; font-weight: 500; line-height: 1.6;">{{ __('messages.list5_1') }}</span>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 12px; padding: 12px 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #0e8296; transition: all 0.3s ease;">
                            <i class="fas fa-check-circle" style="color: #0e8296; font-size: 18px; margin-top: 2px; flex-shrink: 0;"></i>
                            <span style="color: #1a1a2e; font-size: 14px; font-weight: 500; line-height: 1.6;">{{ __('messages.list5_2') }}</span>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 12px; padding: 12px 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #58c0ef; transition: all 0.3s ease;">
                            <i class="fas fa-check-circle" style="color: #58c0ef; font-size: 18px; margin-top: 2px; flex-shrink: 0;"></i>
                            <span style="color: #1a1a2e; font-size: 14px; font-weight: 500; line-height: 1.6;">{{ __('messages.list5_3') }}</span>
                        </li>
                        <li style="display: flex; align-items: flex-start; gap: 12px; padding: 12px 15px; background: #f8f9fa; border-radius: 10px; border-left: 4px solid #0e8296; transition: all 0.3s ease;">
                            <i class="fas fa-check-circle" style="color: #0e8296; font-size: 18px; margin-top: 2px; flex-shrink: 0;"></i>
                            <span style="color: #1a1a2e; font-size: 14px; font-weight: 500; line-height: 1.6;">{{ __('messages.list5_4') }}</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Button - CENTERED -->
                <div class="text-center">
                    <a href="{{route('exibiteur')}}" class="vs-btn" style="background: linear-gradient(135deg, #58c0ef 0%, #0e8296 100%); border: none; padding: 15px 40px; border-radius: 10px; color: white; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; transition: all 0.3s ease; box-shadow: 0 8px 20px rgba(88,192,239,0.3);">
                        {{ __('messages.exhibit') }}
                        <i class="far fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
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

    
<section class="space service-layout3 overflow-hidden position-relative">
    <div class="container">
        <div class="title-area text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
            <span class="sec-subtitle">{{ __('messages.ttt3') }}</span>
            <h2 class="sec-title">{{ __('messages.ttt4') }}</h2>
            <div class="sec-line"></div>
        </div>
        <div class="row vs-carousel" data-slide-show="4" data-lg-slide-show="3"
            data-md-slide-show="2" data-center-mode="true" data-xl-center-mode="true" data-ml-center-mode="true"
            data-lg-center-mode="true" data-md-center-mode="true" data-sm-center-mode="true"
            data-xs-center-mode="true" data-arrows="true" data-dots="false">
            
            <div class="col-auto">
                <div class="service-style3">
                    <div class="video-wrapper">
                        <div class="video-thumbnail">
                            <img src="{{asset('assets/video/Seafood_4_Africa 2024_1.png')}}" alt="Seafood 4 Africa Opening">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <video class="service-video" preload="metadata" poster="{{asset('assets/video/Seafood_4_Africa 2024_1.png')}}">
                            <source src="{{asset('assets/video/Seafood_4_Africa 2024_1.mp4')}}" type="video/mp4">
                        </video>
                    </div>
                    <div class="video-info">
                        <h3 class="video-title">{{ __('Opening Ceremony') }}</h3>
                        <p class="video-description">Seafood 4 Africa 2024</p>
                    </div>
                </div>
            </div>

            <div class="col-auto">
                <div class="service-style3">
                    <div class="video-wrapper">
                        <div class="video-thumbnail">
                            <img src="{{asset('assets/video/Seafood_4_Africa 2024_2.png')}}" alt="Conference Highlights">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <video class="service-video" preload="metadata" poster="{{asset('assets/video/Seafood_4_Africa 2024_2.png')}}">
                            <source src="{{asset('assets/video/Seafood_4_Africa 2024_2.mp4')}}" type="video/mp4">
                        </video>
                    </div>
                    <div class="video-info">
                        <h3 class="video-title">{{ __('Conference Highlights') }}</h3>
                        <p class="video-description">Key moments from the event</p>
                    </div>
                </div>
            </div>

            <div class="col-auto">
                <div class="service-style3">
                    <div class="video-wrapper">
                        <div class="video-thumbnail">
                            <img src="{{asset('assets/video/Seafood_4_Africa 2024_3.png')}}" alt="Industry Leaders">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <video class="service-video" preload="metadata" poster="{{asset('assets/video/Seafood_4_Africa 2024_3.png')}}">
                            <source src="{{asset('assets/video/Seafood_4_Africa 2024_3.mp4')}}" type="video/mp4">
                        </video>
                    </div>
                    <div class="video-info">
                        <h3 class="video-title">{{ __('Industry Leaders Panel') }}</h3>
                        <p class="video-description">Expert discussions</p>
                    </div>
                </div>
            </div>

            <div class="col-auto">
                <div class="service-style3">
                    <div class="video-wrapper">
                        <div class="video-thumbnail">
                            <img src="{{asset('assets/video/Seafood_4_Africa 2024_4.png')}}" alt="Dakhla Forum">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <video class="service-video" preload="metadata" poster="{{asset('assets/video/Seafood_4_Africa 2024_4.png')}}">
                            <source src="{{asset('assets/video/الداخلة.. انطلاق فعاليات منتدى _Seafood_4_Africa 2024_4.mp4')}}" type="video/mp4">
                        </video>
                    </div>
                    <div class="video-info">
                        <h3 class="video-title">{{ __('Dakhla Forum Launch') }}</h3>
                        <p class="video-description">انطلاق الفعاليات</p>
                    </div>
                </div>
            </div>

            <div class="col-auto">
                <div class="service-style3">
                    <div class="video-wrapper">
                        <div class="video-thumbnail">
                            <img src="{{asset('assets/video/Seafood_4_Africa 2024_5.png')}}" alt="Exhibition Tour">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <video class="service-video" preload="metadata" poster="{{asset('assets/video/Seafood_4_Africa 2024_5.png')}}">
                            <source src="{{asset('assets/video/Seafood_4_Africa 2024_5.mp4')}}" type="video/mp4">
                        </video>
                    </div>
                    <div class="video-info">
                        <h3 class="video-title">{{ __('Exhibition Tour') }}</h3>
                        <p class="video-description">Discover the stands</p>
                    </div>
                </div>
            </div>

            <div class="col-auto">
                <div class="service-style3">
                    <div class="video-wrapper">
                        <div class="video-thumbnail">
                            <img src="{{asset('assets/video/Seafood_4_Africa 2024_6.png')}}" alt="Networking Sessions">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <video class="service-video" preload="metadata" poster="{{asset('assets/video/Seafood_4_Africa 2024_6.png')}}">
                            <source src="{{asset('assets/video/Seafood_4_Africa 2024_6.mp4')}}" type="video/mp4">
                        </video>
                    </div>
                    <div class="video-info">
                        <h3 class="video-title">{{ __('Networking Sessions') }}</h3>
                        <p class="video-description">Business connections</p>
                    </div>
                </div>
            </div>

            <div class="col-auto">
                <div class="service-style3">
                    <div class="video-wrapper">
                        <div class="video-thumbnail">
                            <img src="{{asset('assets/video/Seafood_4_Africa 2024_7.png')}}" alt="Closing Ceremony">
                            <div class="play-button">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                        <video class="service-video" preload="metadata" poster="{{asset('assets/video/Seafood_4_Africa 2024_7.png')}}">
                            <source src="{{asset('assets/video/Seafood_4_Africa 2024_7.mp4')}}" type="video/mp4">
                        </video>
                    </div>
                    <div class="video-info">
                        <h3 class="video-title">{{ __('Closing Ceremony') }}</h3>
                        <p class="video-description">Event wrap-up</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Modal -->
    <div class="video-modal" id="videoModal">
        <div class="video-modal-overlay"></div>
        <div class="video-modal-content">
            <button class="video-modal-close">
                <i class="fas fa-times"></i>
            </button>
            <div class="video-modal-player">
                <video id="modalVideo" controls>
                    <source src="" type="video/mp4">
                </video>
            </div>
        </div>
    </div>
</section>
<!-- Swiper JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

@endsection 
                @extends('Layouts.master')
                @section('content')

                <div class="breadcumb-wrapper" data-bg-src="assets/img/breadcrumb/forum_peche.webp">
                        <div class="container">
                            <div class="breadcumb-content">
                                <div class="breadcumb-menu-wrap">
                                    <ul class="breadcumb-menu">
                                    
                                        <li>{{ __('messages.pageabout') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!--==============================
                    Team Details Area
                    ==============================-->

                    <section class="bg-white space  overflow-hidden">
                        <div class="container">
                            <div class="row gx-60 align-items-center">
                                <div class="col-lg-6">
                                    <div class="picture-box1">
                                        <div class="img-1">
                                            <img src="assets/img/about/about2.webp" alt="about Img">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                        <div class="title-area mb-30 text-start wow fadeInUp wow-animated" data-wow-delay="0.3s">
                                            <span class="sec-subtitle">{{ __('messages.pageabouttitle1') }} </span>
                                            <h2 class="sec-title">{{ __('messages.pageabouttitle2') }}</h2>
                                            <div class="sec-line sec-line-left"></div>
                                        </div>
                                        <p class="explore-text">
                                        {{ __('messages.pageaboutpara1') }}
                                        </p>
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </section>
                    <section class="bg-white team-details position-relative overflow-hidden">
                        <div class="container">
                            <div class="row align-items-center g-5">
                                <div class="col-lg-6">
                                
                                    <p class="explore-text">
                                    {{ __('messages.pageaboutpara2') }}
                        <br>
                                    </p>
                                    <a href="{{route('exibiteur')}}" class="vs-btn">{{ __('messages.exhibit') }}<i class="far fa-arrow-right"></i></a>
                                </div>
                                <div class="col-lg-6 col-xl-6">
                                    <div class="about-img">
                                        <img src="assets/img/about/about1.webp" alt="team-details">
                                    
                                    </div>
                                </div>
                            </div>
                            <div class="team-description">
                                <h2></h2>
                                <div class="title-divider2"></div>
                            <p>
                            {{ __('messages.pageaboutpara2') }}
                            </p> 
                            </div>
                        </div>
                    </section>

                    
                <section class="bg-white team-details position-relative overflow-hidden">
                        <div class="container">
                    
                                
                        <div class="team-description">
                                <h2>{{ __('messages.pageabouttitle18') }}</h2>
                                <div class="title-divider2"></div>
                            <p>{{ __('messages.pageabouttext12') }}</p>
                            <p>{{ __('messages.pageabouttext13') }}</p>
                            <p>{{ __('messages.pageabouttext14') }}</p>
                            <p>{{ __('messages.pageabouttext15') }}</p>
                        
                            </div> 
                        
                        </div>
                    </section>

                    <section class="space-bottom">
                        <div class="container-fluid">
                            <div class="title-area text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
                                <h2 class="">{{ __('messages.pageabouttitle3') }}</h2>
                                <p class="text-center">{{ __('messages.pageaboutpara3') }} </p>
                                <div class="sec-line"></div>
                            </div>
                            <div class="row vs-carousel" data-arrows="true" data-wow-delay="0.4s" data-slide-show="5"
                            data-lg-slide-show="4" data-md-slide-show="2" data-center-mode="true" data-xl-center-mode="true"
                            data-ml-center-mode="true" data-lg-center-mode="true" data-md-center-mode="true"
                            data-sm-center-mode="true">
                                <div class="col-auto">
                                    <div class="service_style5">
                                        <div class="service_inner mega-hover">
                                            <div class="service_img">
                                                <img src="assets/img/service/spot-1-1.png" alt="service-img">
                                            </div>
                                            <div class="service_icon">
                                                <a  class="icon-btn"><i class="far fa-arrow-up"></i></a>
                                            </div>
                                            <div class="service_content">
                                                <a >
                                                    <h2 class="service_title">{{ __('messages.pageaboutlist1') }}</h2>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="service_style5">
                                        <div class="service_inner mega-hover">
                                            <div class="service_img">
                                                <img src="assets/img/service/spot-1-2.png" alt="service-img">
                                            </div>
                                            <div class="service_icon">
                                                <a  class="icon-btn"><i class="far fa-arrow-up"></i></a>
                                            </div>
                                            <div class="service_content">
                                                <a >
                                                    <h2 class="service_title">{{ __('messages.pageaboutlist2') }}</h2>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="service_style5">
                                        <div class="service_inner mega-hover">
                                            <div class="service_img">
                                                <img src="assets/img/service/spot-1-3.png" alt="service-img">
                                            </div>
                                            <div class="service_icon">
                                                <a  class="icon-btn"><i class="far fa-arrow-up"></i></a>
                                            </div>
                                            <div class="service_content">
                                                <a >
                                                    <h2 class="service_title">{{ __('messages.pageaboutlist3') }}</h2>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="service_style5">
                                        <div class="service_inner mega-hover">
                                            <div class="service_img">
                                                <img src="assets/img/service/spot-1-4.png" alt="service-img">
                                            </div>
                                            <div class="service_icon">
                                                <a  class="icon-btn"><i class="far fa-arrow-up"></i></a>
                                            </div>
                                            <div class="service_content">
                                                <a >
                                                    <h2 class="service_title">{{ __('messages.pageaboutlist4') }}
                </h2>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class=" service-layout3 overflow-hidden position-relative">
                        <div class="container">
                            <div class="title-area text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
                                
                                <h2 class="sec-title">{{ __('messages.pageabouttitle4') }}</h2>
                                <div class="sec-line"></div>
                            </div>
                            <div class="row vs-carousel" data-slide-show="4" data-lg-slide-show="3"
                            data-md-slide-show="2"  data-center-mode="true" data-xl-center-mode="true" data-ml-center-mode="true"
                            data-lg-center-mode="true" data-md-center-mode="true"  data-sm-center-mode="true"
                            data-xs-center-mode="true" data-arrows="true" data-dots="false">
                                <div class="col-4">
                                    <div class="service-style3" data-bg-src="assets/img/service/1.png">
                                        <div class="service-content">
                                            <div class="service-icon"><img src="assets/img/icon/sr-1-1.svg" alt="icon"></div>
                                            <h3 class="service-title h6"><a class="text-inherit" >{{ __('messages.pageabouttitle5') }}</a></h3>
                                            <p class="service-text">{{ __('messages.pageabouttext1') }}</p>
                                        </div>
                                    
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="service-style3" data-bg-src="assets/img/service/2.png">
                                        <div class="service-content">
                                            <div class="service-icon"><img src="assets/img/icon/sr-1-3.svg" alt="icon"></div>
                                            <h3 class="service-title h6"><a class="text-inherit" >{{ __('messages.pageabouttitle6') }}</a></h3>
                                            <p class="service-text">{{ __('messages.pageabouttext2') }}</p>
                                        </div>
                                        
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="service-style3" data-bg-src="assets/img/service/3.png">
                                        <div class="service-content">
                                            <div class="service-icon"><img src="assets/img/icon/sr-1-5.svg" alt="icon"></div>
                                            <h3 class="service-title h6"><a class="text-inherit" >{{ __('messages.pageabouttitle7') }}</a></h3>
                                            <p class="service-text">{{ __('messages.pageabouttext3') }}</p>
                                        </div>
                                    
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <div class="service-style3" data-bg-src="assets/img/service/sr-1-6.png">
                                        <div class="service-content">
                                            <div class="service-icon"><img src="assets/img/icon/sr-1-6.svg" alt="icon"></div>
                                            <h3 class="service-title h6"><a class="text-inherit" >{{ __('messages.pageabouttitle8') }}</a></h3>
                                            <p class="service-text">{{ __('messages.pageabouttext4') }}</p>
                                        </div>
                                    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>



                    <section class="space mt-5">
                    <div class="title-area text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
                    <h2 class="sec-title">{{ __('messages.pageabouttitle9') }}</h2>
                    <div class="sec-line"></div>
                    </div>
                <div class="container">
                <div class="row g-4">
                <div class="col-lg-6">
                <div class="feature-style1">
                <div class="feature-body">
                <div class="row align-items-center">
                <div class="col-md-auto col-12 position-relative">
                <div class="feature-img">
                <img src="{{asset('assets/img/service/product4.webp')}}" alt="stand fenip dans le salon halieutique">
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
                <a class="text-inherit" href="{{route('exhibit')}}">{{ __('messages.pageabouttitle10') }}</a>
                </h3>
                <p class="feature-text">{{ __('messages.pageabouttext5') }}</p>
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
                <img src="{{asset('assets/img/service/product1.webp')}}" alt="des exposants au niveau du forum international de la peche">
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
                <a class="text-inherit" href="{{route('visiteur')}}">{{ __('messages.pageabouttitle11') }}</a>
                </h3>
                <p class="feature-text">{{ __('messages.pageabouttext6') }}</p>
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
                <img src="{{asset('assets/img/service/product2.webp')}}" alt="des exposants au niveau du forum international de la peche">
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
                <a class="text-inherit" href="{{route('visiteur')}}">{{ __('messages.pageabouttitle12') }}</a>
                </h3>
                <p class="feature-text">{{ __('messages.pageabouttext7') }}</p>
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
                <img src="{{asset('assets/img/service/product3.webp')}}" alt="des exposants au niveau du forum international de la peche">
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
                <a class="text-inherit" href="{{route('visiteur')}}">{{ __('messages.pageabouttitle13') }}</a>
                </h3>
                <p class="feature-text">{{ __('messages.pageabouttext8') }}</p>

                </div>
                </div>
                </div>
                </div>
                </div>
                </div>
                </div>
                </div>
                </section>

                <section class="shop-layout1  mt-5 space-extra-bottom" >

                <div class="container">
                <div class="title-area text-center wow fadeInUp wow-animated" data-wow-delay="0.3s">
                <h2 >{{ __('messages.pageabouttitle14') }}</h2>
                <div class="sec-line"></div>
                </div>
                <div class="row vs-carousel" data-arrows="true" data-wow-delay="0.4s" data-slide-show="4"
                data-lg-slide-show="3" data-md-slide-show="2" data-center-mode="true" data-xl-center-mode="true"
                data-ml-center-mode="true" data-lg-center-mode="true" data-md-center-mode="true"
                data-sm-center-mode="true">

                <div class="col-auto">
                <div class="service-style1">
                <div class="service-img"><img src="{{asset('assets/img/service/product2.webp')}}" alt="service thumbnail"></div>
                <div class="service-icon"><img src="{{asset('assets/img/icon/sr-1-6.svg')}}" alt="icon"></div>
                <h3 class="service-title h6"><a class="text-inherit">{{ __('messages.pageabouttitle15') }}</a></h3>
                <p class="service-text"> {{ __('messages.pageabouttext9') }}</p>
                </div>
                </div>
                <div class="col-auto">
                <div class="service-style1">
                <div class="service-img"><img src="{{asset('assets/img/service/product3.webp')}}" alt="service thumbnail"></div>
                <div class="service-icon"><img src="{{asset('assets/img/icon/sr-1-3.svg')}}" alt="icon"></div>
                <h3 class="service-title h6"><a class="text-inherit"> </a>{{ __('messages.pageabouttitle16') }}</h3>
                <p class="service-text">{{ __('messages.pageabouttext10') }}</p>
                <div class="link-btn">
                </div>
                </div>
                </div>
                <div class="col-auto">
                <div class="service-style1">
                <div class="service-img"><img src="{{asset('assets/img/service/chiffre2.webp')}}" alt="service thumbnail"></div>
                <div class="service-icon"><img src="{{asset('assets/img/icon/sr-1-5.svg')}}" alt="icon"></div>
                <h3 class="service-title h6"><a class="text-inherit">{{ __('messages.pageabouttitle17') }}</a></h3>
                <p class="service-text">{{ __('messages.pageabouttext11') }}</p>
                <div class="link-btn">
                </div>
                </div>
                </div>
                </div>
                </div>
                </section>
                    


                @endsection
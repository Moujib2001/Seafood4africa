@extends('Layouts.master')
@section('content')

<div class="breadcumb-wrapper" data-bg-src="assets/img/breadcrumb/img2.webp">
        <div class="container">
            <div class="breadcumb-content">
                
                <div class="breadcumb-menu-wrap">
                    <ul class="breadcumb-menu">
                       
                        <li>{{ __('messages.titlecard1') }}</li>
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
                            <img src="assets/img/about/des rencontres B2B.webp" alt="about Img">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                        <div class="title-area mb-30 text-start wow fadeInUp wow-animated" data-wow-delay="0.3s">
                            <span class="sec-subtitle">{{ __('messages.titlestand') }}</span>
                            <h2 class="sec-title">{{ __('messages.title5') }}</h2>
                            <div class="sec-line sec-line-left"></div>
                        </div>
                        <p class="explore-text">
                        {{ __('messages.text5') }}      
                        </p>
                        <div class="explore-list">
                            <ul class="list-unstyled">
                                <li>{{ __('messages.list5_1') }}</li>
                                <li>{{ __('messages.list5_2') }}</li>
                                <li>{{ __('messages.list5_3') }}</li>
                                <li>{{ __('messages.list5_4') }}</li>
                            </ul>
                        </div>
                        <a href="{{route('exibiteur')}}" class="vs-btn">{{ __('messages.exhibit') }}<i class="far fa-arrow-right"></i></a>      
                </div>
            </div>
        </div>
    </section>
    <section class="bg-white team-details space position-relative overflow-hidden">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="title-area text-start wow fadeInUp wow-animated" data-wow-delay="0.3s">
                        <h2 class="sec-title">{{ __('messages.title1exibitor') }}</h2>
                        <span class="sec-subtitle">{{ __('messages.title1exibitor2') }}</span>
                    </div>
                    <p class="explore-text">
                    {{ __('messages.title1exibitor3') }} 
                    </p>
                    <div class="explore-list">
                <ul class="list-unstyled">
                    <li>{{ __('messages.title1exibitor4') }}</li>
                    <li>{{ __('messages.title1exibitor5') }}</li>
                    <li>{{ __('messages.title1exibitor6') }}</li>
                    <li>{{ __('messages.title1exibitor7') }} </li>
                </ul>
            </div>
                
                   
                </div>
                <div class="col-lg-6 col-xl-6">
                    <div class="about-img">
                        <img src="assets/img/breadcrumb/img.webp" alt="team-details">
                      
                    </div>
                </div>
            </div>
            <div class="team-description">
                <h2>{{ __('messages.title1exibitor8') }}</h2>
                <div class="title-divider2"></div>
             <p>
             {{ __('messages.title1exibitor9') }}
             </p>
             <p>{{ __('messages.title1exibitor10') }}</p>
             <p>
             {{ __('messages.title1exibitor11') }}
             </p>
           
            </div>
            <a href="{{route('exibiteur')}}" class="vs-btn"> {{ __('messages.BookYourBooth') }} <i class="far fa-arrow-right"></i></a>   
           
        </div>
    </section>



 
    



@endsection
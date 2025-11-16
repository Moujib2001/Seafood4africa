@extends('Layouts.master')
@section('content')

    <!--==============================
    Breadcumb
    ============================== -->
    <div class="breadcumb-wrapper" data-bg-src="assets/img/breadcrumb/breadcrumb-1-1.png">
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">{{ __('messages.contact') }}</h1>
                <div class="breadcumb-menu-wrap">
                    <ul class="breadcumb-menu ">
                       
                        <li>{{ __('messages.contact') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!--==============================
    Contact Form Area
    ==============================-->
   

    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="contact-form">
                <div class="title-area text-start mb-40">
                    <h1 class="sec-subtitle">{{ __('messages.pageexibiteurtransfer19') }}</h1>
                
                    <div class="sec-line sec-line-left"></div>
                </div>
                <div class="row">
                    <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.4s">
                        <form class="form-style2 ajax-contact" action="{{route('visiteur_contact')}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <input name="name" id="name" type="text" placeholder="{{ __('messages.pageexibiteurtransfer14') }}" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input name="email" id="email" type="email" placeholder="{{ __('messages.pageexibiteurtransfer15') }}" required>
                                </div>
                                <div class="col-md-12 form-group">
                                    <input name="phone" id="phone" type="text" placeholder="{{ __('messages.pageexibiteurtransfer16') }}" required>
                                </div>
                                <div class="col-md-12 form-group">
                                    <textarea name="message" id="message" placeholder="{{ __('messages.pageexibiteurtransfer17') }}"></textarea>
                                </div>
                                <div class="col-12 form-group mb-2">
                                    <button type="submit" class="vs-btn">{{ __('messages.pageexibiteurtransfer25') }}</button>
                                </div>
                            </div>
                           
                        </form>                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--==============================
    contace-box Area
    ==============================-->

    <!--==============================
    Map Area
    ==============================-->
    <div class="container-fluid p-0">
        <div class="ratio ratio-21x9" style="height:620px">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3324.0646116225817!2d-7.664927425986872!3d33.57767164264282!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xda7d32372d32203%3A0xde21f75e4ae61e98!2sFENIP!5e0!3m2!1sen!2sma!4v1722529584107!5m2!1sen!2sma" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>


@endsection
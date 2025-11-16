@extends('Layouts.master')
@section('content')

   
    <!--==============================
    Breadcumb
    ============================== -->
    <div class="breadcumb-wrapper" data-bg-src="assets/img/breadcrumb/breadcrumb-1-1.png">
        <div class="container">
            <div class="breadcumb-content">
                <h1 class="breadcumb-title">{{ __('messages.titlecard1') }}</h1>
                <div class="breadcumb-menu-wrap">
                    <ul class="breadcumb-menu">
                       
                        <li>{{ __('messages.titlecard1') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <section class="bg-white team-details space position-relative overflow-hidden">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-12">
                    <div class="title-area text-start wow fadeInUp wow-animated" data-wow-delay="0.3s">
                        <h2 class="sec-title">{{ __('messages.pageexibiteurtransfer1') }}</h2>
                        
                    </div>
                    <p >
                    {{ __('messages.pageexibiteurtransfer2') }}
                    </p>
                    <h2 class="sec-title">{{ __('messages.pageexibiteurtransfer3') }}</h2>
                    <div class="explore-list">
                <ul class="list-unstyled">
                    <li>{{ __('messages.pageexibiteurtransfer4') }}</li>
                    <li>{{ __('messages.pageexibiteurtransfer5') }}</li>
                    <li>{{ __('messages.pageexibiteurtransfer6') }}</li>
                    <li>{{ __('messages.pageexibiteurtransfer7') }}</li>
                </ul>
            </div>
                
                   
                </div>
             
            </div>
            <div class="team-description">
                <h2>{{ __('messages.pageexibiteurtransfer8') }}</h2>
                <div class="title-divider2"></div>
             <p>
             {{ __('messages.pageexibiteurtransfer9') }}
             </p>
            </div>
              
           
        </div>
    </section>

    <!--==============================
    Contact Form Area
    ==============================-->
    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="contact-form">
                <div class="title-area text-start mb-40">
                    <span class="sec-subtitle">{{ __('messages.pageexibiteurtransfer10') }}</span>
                    <h3>{{ __('messages.pageexibiteurtransfer10') }}</h3>
                    <p>
                    {{ __('messages.pageexibiteurtransfer11') }}
                    </p>
                    <p>{{ __('messages.pageexibiteurtransfer12') }}</p>
                    <p>
                    {{ __('messages.pageexibiteurtransfer13') }}
                    </p>
                    <div class="sec-line sec-line-left"></div>
                </div>

                <div class="row">
                    <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.4s">
                        <form class="form-style2 ajax-contact" action="{{route("exibitor_contact")}}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <input name="name" id="name" type="text" placeholder="{{ __('messages.pageexibiteurtransfer14') }}" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input name="email" id="email" type="email" placeholder="{{ __('messages.pageexibiteurtransfer15') }}" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input name="phone" id="name" type="text" placeholder="{{ __('messages.pageexibiteurtransfer16') }}" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input name="company_name" id="company_name" type="text" placeholder="{{ __('messages.pageexibiteurtransfer17') }}" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input name="accompagne_de" id="accompagne_de" type="text" placeholder="{{ __('messages.pageexibiteurtransfer18') }}" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input name="represente_par" id="represente_par" type="text" placeholder="{{ __('messages.pageexibiteurtransfer19') }}" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input name="membre_FENIP" id="membre_FENIP" type="text" placeholder="{{ __('messages.pageexibiteurtransfer20') }}" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input name="domaine_activite" id="domaine_activite" type="text" placeholder="{{ __('messages.pageexibiteurtransfer21') }}" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input name="national_international" id="national_international" type="text" placeholder="{{ __('messages.pageexibiteurtransfer22') }}" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <input name="sous_secteur" id="sous_secteur" type="text" placeholder="{{ __('messages.pageexibiteurtransfer23') }}" required>
                                </div>
                                <div class="col-md-12 form-group">
                                    <input name="reunion_BtoB" id="reunion_BtoB" type="text" placeholder="{{ __('messages.pageexibiteurtransfer24') }}" required>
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
    Map Area
    ==============================-->
    <div class="container-fluid p-0">
        <div class="ratio ratio-21x9" style="height:620px">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2619.960790176807!2d-15.908894799999995!3d23.755281199999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xc2249c388ed5e89%3A0x21ed7de63b44bbe6!2sCongress%20Palace!5e1!3m2!1sen!2sma!4v1727708955970!5m2!1sen!2sma" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>

 

@endsection
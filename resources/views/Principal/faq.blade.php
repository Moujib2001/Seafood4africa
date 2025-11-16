@extends('Layouts.master')
@section('content')

<section class="question mt-5">

        <div class="container">
         
            <div id="faqVersion1" class="service_style4 accordion g-5">   
                <div class="service_inner accordion-item">
                    <div class="background-image image-hover" data-bg-src="assets/img/bg/accordion-bg-1-1.png"></div>
                    <div class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            <div class="service-top">
                                <div class="service_left">
                                    <span class="number">01</span>
                                    <h3 class="service_title">{{ __('messages.pagefaqtransfer1') }}</h3>
                                </div>
                            
                            </div>
                        </button>
                    </div>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqVersion1">
                        <div class="accordion-body">
                            <p>
                                
                            - {{ __('messages.pagefaqtransfer2') }}<br>
                               
                            - {{ __('messages.pagefaqtransfer3') }}

                            </p>
                        </div>
                    </div>
                </div>
                <div class="service_inner accordion-item">
                    <div class="background-image image-hover" data-bg-src="assets/img/bg/accordion-bg-1-1.png"></div>
                    <div class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <div class="service-top">
                                <div class="service_left">
                                    <span class="number">02</span>
                                    <h3 class="service_title">{{ __('messages.pagefaqtransfer4') }}</h3>
                                </div>
                             
                            </div>
                        </button>
                    </div>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqVersion1">
                        <div class="accordion-body">
                            <p>
                            {{ __('messages.pagefaqtransfer5') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="service_inner accordion-item">
                    <div class="background-image image-hover" data-bg-src="assets/img/bg/accordion-bg-1-1.png"></div>
                    <div class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <div class="service-top">
                                <div class="service_left">
                                    <span class="number">03</span>
                                    <h3 class="service_title">{{ __('messages.pagefaqtransfer6') }}</h3>
                                </div>
                              
                            </div>
                        </button>
                    </div>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqVersion1">
                        <div class="accordion-body">
                            <p>
                            {{ __('messages.pagefaqtransfer7') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="service_inner accordion-item">
                    <div class="background-image image-hover" data-bg-src="assets/img/bg/accordion-bg-1-1.png"></div>
                    <div class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            <div class="service-top">
                                <div class="service_left">
                                    <span class="number">04</span>
                                    <h3 class="service_title">{{ __('messages.pagefaqtransfer8') }}</h3>
                                </div>
                            
                            </div>
                        </button>
                    </div>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqVersion1">
                        <div class="accordion-body">
                            <p>
                            {{ __('messages.pagefaqtransfer9') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="service_inner accordion-item">
                    <div class="background-image image-hover" data-bg-src="assets/img/bg/accordion-bg-1-1.png"></div>
                    <div class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <div class="service-top">
                                <div class="service_left">
                                    <span class="number">05</span>
                                    <h3 class="service_title">{{ __('messages.pagefaqtransfer10') }}</h3>
                                </div>
                              
                            </div>
                        </button>
                    </div>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqVersion1">
                        <div class="accordion-body">
                            <p>
                            {{ __('messages.pagefaqtransfer11') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
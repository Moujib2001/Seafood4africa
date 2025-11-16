@extends('Layouts.master')
@section('content')

    <!--==============================
    Breadcumb
    ============================== -->
    <div class="breadcumb-wrapper" data-bg-src="assets/img/breadcrumb/header_prg.png">
        <div class="container">
            <div class="breadcumb-content">
               
                <div class="breadcumb-menu-wrap">
                    <ul class="breadcumb-menu">
                        <li>{{ __('messages.programme') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>


    <section class="bg-white team-details  position-relative overflow-hidden">
    <div class="title-area text-center wow fadeInUp wow-animated mt-5" data-wow-delay="0.3s">
                <span class="sec-subtitle">{{ __('messages.programme1') }}</span>
                <h1 class="sec-title" style="color:#0F6BAC;">{{ __('messages.programme2') }}</h1>
                <div class="sec-line"></div>
            </div>

        <div class="container">
            <div class="row align-items-center g-5">
            <div class="team-description">
                <h1>{{ __('messages.programme3') }}</h1>
                <div class="title-divider2"></div>
             <div class="explore-list mt-5">
             <span class="sec-subtitle">{{ __('messages.programme4') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme5') }}</li>
             <li>{{ __('messages.programme6') }}</li>
            
         </ul>
     </div>
             <div class="explore-list">
             <span class="sec-subtitle">{{ __('messages.programme7') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme8') }}</li>
             <li>{{ __('messages.programme9') }}</li>
            
         </ul>
     </div>
             <div class="explore-list">
             <span class="sec-subtitle">{{ __('messages.programme10') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme11') }}</li>
             <li>{{ __('messages.programme12') }}</li>
            
         </ul>
     </div>
             <div class="explore-list">
             <span class="sec-subtitle">{{ __('messages.programme13') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme14') }}</li>
             <li>{{ __('messages.programme15') }}</li>
            
         </ul>
     </div>
            </div>
            <div class="team-description">
                <h1>{{ __('messages.programme16') }}</h1>
                <div class="title-divider2"></div>
             <div class="explore-list mt-5">
             <span class="sec-subtitle">{{ __('messages.programme17') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme18') }}</li>
             <li>{{ __('messages.programme19') }}</li>
            
         </ul>
     </div>
             <div class="explore-list">
             <span class="sec-subtitle">{{ __('messages.programme20') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme21') }}</li>
             <li>{{ __('messages.programme22') }}</li>
            
         </ul>
     </div>
             <div class="explore-list">
             <span class="sec-subtitle">{{ __('messages.programme23') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme24') }}</li>
             <li>{{ __('messages.programme25') }}</li>
            
         </ul>
     </div>
             <div class="explore-list">
             <span class="sec-subtitle">{{ __('messages.programme26') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme27') }}</li>
             <li>{{ __('messages.programme28') }}</li>
            
         </ul>
     </div>
            </div>
            <div class="team-description">
                <h1>{{ __('messages.programme29') }}</h1>
                <div class="title-divider2"></div>
             <div class="explore-list mt-5">
             <span class="sec-subtitle">{{ __('messages.programme30') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme31') }}</li>
             <li>{{ __('messages.programme32') }}.</li>
            
         </ul>
     </div>
             <div class="explore-list">
             <span class="sec-subtitle">{{ __('messages.programme33') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme34') }}</li>
             <li>{{ __('messages.programme35') }}</li>
            
         </ul>
     </div>
             <div class="explore-list">
             <span class="sec-subtitle">{{ __('messages.programme36') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme37') }}</li>
             <li>{{ __('messages.programme38') }}</li>
            
         </ul>
     </div>
             <div class="explore-list">
             <span class="sec-subtitle">{{ __('messages.programme39') }}</span>
         <ul class="list-unstyled">
             <li>{{ __('messages.programme40') }}</li>
             <li>{{ __('messages.programme41') }}</li>
            
         </ul>
     </div>
            </div>
        
           
        </div>
    </section>
    <section class="overflow-hidden space-top position-relative mt-5">
        <div class="shape-mockup explore-shape jump-img d-none d-xxl-block">
            <img src="" alt="explore shape">
        </div>
        <div class="container">
         
            <div class="row  arrow-style2" data-arrows="true" data-slide-show="2" data-lg-slide-show="2" data-md-slide-show="2">
                <div class="col-md-4">
                    <div class="team_style2 space-style1">
                        <div class="team_img"><a ><img src="assets/img/team/Monsieur_Mohamed_Sadiki.png" alt="member"></a><br>
                        <h6 class="title text-center mt-5">{{ __('messages.pageprogramtransfer1') }}</h6>
                        <p class="title text-center">{{ __('messages.pageprogramtransfer2') }}</p>
                    </div>
                    
                    </div>
                    
                </div>
                <div class="col-md-4">
                    <div class="team_style2 space-style1">
                        <div class="team_img"><a ><img src="assets/img/team/Monsieur_Hassan_SENTISSI_EL_IDRISSI.png" alt="member"></a>
                        <h6 class="title text-center mt-5">{{ __('messages.pageprogramtransfer3') }}</h6>
                        <p class="title text-center">{{ __('messages.pageprogramtransfer4') }}</p>
                    </div>
                       
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="team_style2 space-style1">
                       <div class="team_img"><a ><img src="assets/img/team/Monsieur_Ryad_MEZZOUR.png" alt="member"></a>
                        <h6 class="title text-center mt-5">{{ __('messages.pageprogramtransfer5') }}</h6>
                        <p class="title text-center">{{ __('messages.pageprogramtransfer6') }}</p>
                       </div>
                     
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="team_style2 space-style1">
                        <div class="team_img"><a ><img src="assets/img/team/team-2-6.png" alt="member"></a>
                        <h6 class="title text-center mt-5">{{ __('messages.pageprogramtransfer7') }}</h6>
                        <p class="title text-center">{{ __('messages.pageprogramtransfer8') }}</p>
                    </div>
                     
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="team_style2 space-style1">
                        <div class="team_img"><a ><img src="assets/img/team/team-2-4.png" alt="member"></a>
                        <h6 class="title text-center mt-5">{{ __('messages.pageprogramtransfer9') }}</h6>
                        <p class="title text-center">{{ __('messages.pageprogramtransfer10') }}</p>
                    </div>
                     
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="team_style2 space-style1">
                        <div class="team_img"><a ><img src="assets/img/team/team-2-5.png" alt="member"></a>
                        <h6 class="title text-center mt-5">{{ __('messages.pageprogramtransfer11') }}</h6>
                        <p class="title text-center">{{ __('messages.pageprogramtransfer12') }}</p>
                    </div>
                                        </div>
                </div>
                <div class="col-md-4">
                    <div class="team_style2 space-style1">
                        <div class="team_img"><a ><img src="assets/img/team/team-2-8.png" alt="member"></a>
                        <h6 class="title text-center mt-5">{{ __('messages.pageprogramtransfer13') }}</h6>
                        <p class="title text-center">{{ __('messages.pageprogramtransfer14') }}</p>
                    </div>
                     
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="team_style2 space-style1">
                        <div class="team_img"><a ><img src="assets/img/team/team-2-9.png" alt="member"></a>
                        <h6 class="title text-center mt-5">{{ __('messages.pageprogramtransfer15') }}</h6>
                        <p class="title text-center">{{ __('messages.pageprogramtransfer16') }}</p>
                    </div>
                     
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="team_style2 space-style1">
                    <div class="team_img"><a ><img src="assets/img/team/team-2-7.png" alt="member"></a>
                        <h6 class="title text-center mt-5">{{ __('messages.pageprogramtransfer17') }}</h6>
                        <p class="title text-center">{{ __('messages.pageprogramtransfer18') }}</p>
                    </div>
                     
                    </div>
                </div>
               
                    
                </div>
            </div>
        </div>

   
    </section>




   
	
   
   








  

@endsection    
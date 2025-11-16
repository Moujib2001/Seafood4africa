@extends('Layouts.master')

@section('description')
{{setting('hotel.description')}}
@endsection

@section('title')
{{setting('hotel.title')}}
@endsection

@section('content')
 <link rel="stylesheet" href="libs/icofont/icofont.min.css">
    <link rel="stylesheet" href="css/tailwind.min.css"> 


    <section class="bg-white team-details position-relative overflow-hidden">

    <div class="flex flex-col">
        <div class="relative w-full py-[70px]">
            <div class="container z-1">
                <div
                    class="grid grid-cols-12 sm:grid-cols-12 md:grid-cols-12 lg:grid-cols-12 xl:grid-cols-12 gap-4 mb-4 justify-center">
                    <div class="col-span-12 sm:col-span-12 md:col-span-12 lg:col-span-12 xl:col-span-12">
                        <div class="w-full relative mb-10">
                            <div class="flex-auto p-4">
                               
                                <div class="text-center mb-5 -mt-10">
                                    <h4
                                        class="my-1 font-semibold text-[30px] md:text-[40px] dark:text-slate-200 mb-5 leading-12">
                                        {{ __('messages.pagehoteltransfer1') }}</h4>
                                  
                                </div>
                                <div class="team-description">
               
               <div class="title-divider2"></div>
            <p>{{ __('messages.pagehoteltransfer2') }}</p>
            <p>{{ __('messages.pagehoteltransfer3') }}</p>

           </div> 
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="grid grid-cols-12 sm:grid-cols-12 md:grid-cols-12 lg:grid-cols-12 xl:grid-cols-12 gap-4 mb-4">
                    <div class="col-span-12 sm:col-span-12 md:col-span-6 lg:col-span-4 xl:col-span-4">
                        <div
                            class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-700/40 rounded-md w-full relative">
                            <div class="flex-auto text-center p-8 md:p-14">
                                <h2
                                    class="font-bold text-2xl capitalize tracking-wide text-center my-4 text-gray-800 dark:text-slate-400">
                                    {{ __('messages.pagehoteltransfer4') }}</h2>
                                <div class="text-base font-medium mb-10 sm:mb-8 lg:mb-10"><span
                                        class="flex items-center justify-center"><ins
                                            class="text-5xl tracking-tight text-gray-800 font-normal no-underline mx-3 dark:text-slate-200">18.900 </ins><span
                                            class="text-gray-400">/dh</span></span></div>
                                <div class="mb-10 flex flex-col items-center sm:block">
                                    <ul role="list"
                                        class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-1 lg:grid-cols-1 xl:grid-cols-1 gap-x-8 gap-y-4">
                                        <li
                                            class="flex  lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                          -  {{ __('messages.pagehoteltransfer5') }}</li>

                                        <li
                                            class="flex  lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer6') }}</li>
                                        <li
                                      
                                            class="flex  lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer7') }}</li>
                                        <li
                                            class="flex lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                          -  {{ __('messages.pagehoteltransfer8') }}</li>
                                        <li
                                            class="flex lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                          -  {{ __('messages.pagehoteltransfer9') }}</li>
                                          <li> <a href="{{route('exibiteur')}}"
                                        class="block mx-auto text-center w-full bg-primary-500 text-white hover:bg-primary-600 rounded-lg font-semibold p-3 focus:outline-none">Get
                                        this package</a></li>
                                    </ul>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 sm:col-span-12 md:col-span-6 lg:col-span-4 xl:col-span-4">
                        <div
                            class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-700/40 rounded-md w-full relative">
                            <div class="flex-auto text-center p-8 md:p-14">
                                <h2
                                    class="font-bold text-2xl capitalize tracking-wide text-center my-4 text-gray-800 dark:text-slate-400">
                                    {{ __('messages.pagehoteltransfer10') }}</h2>
                                <div class="text-base font-medium mb-10 sm:mb-8 lg:mb-10"><span
                                        class="flex items-center justify-center"><ins
                                            class="text-5xl tracking-tight text-gray-800 font-normal no-underline mx-3 dark:text-slate-200">14.300</ins><span
                                            class="text-gray-400">/dh</span></span></div>
                                <div class="mb-10 flex flex-col items-center sm:block">
                                    <ul role="list"
                                        class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-1 lg:grid-cols-1 xl:grid-cols-1 gap-x-8 gap-y-4">
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                          -{{ __('messages.pagehoteltransfer11') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer12') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer13') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer14') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer15') }}</li>
                                            <li> <a href="{{route('exibiteur')}}"
                                        class="block mx-auto text-center w-full bg-primary-500 text-white hover:bg-primary-600 rounded-lg font-semibold p-3 focus:outline-none">Get
                                        this package</a></li>
                                    </ul>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 sm:col-span-12 md:col-span-6 lg:col-span-4 xl:col-span-4">
                        <div
                            class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-700/40 rounded-md w-full relative">
                            <div class="flex-auto text-center p-8 md:p-14">
                                <h2
                                    class="font-bold text-2xl capitalize tracking-wide text-center my-4 text-gray-800 dark:text-slate-400">
                                    {{ __('messages.pagehoteltransfer16') }}</h2>
                                <div class="text-base font-medium mb-10 sm:mb-8 lg:mb-10"><span
                                        class="flex items-center justify-center"><ins
                                            class="text-5xl tracking-tight text-gray-800 font-normal no-underline mx-3 dark:text-slate-200">12.800</ins><span
                                            class="text-gray-400">/dh</span></span></div>
                                <div class="mb-10 flex flex-col items-center sm:block">
                                    <ul role="list"
                                        class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-1 lg:grid-cols-1 xl:grid-cols-1 gap-x-8 gap-y-4">
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer17') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer18') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer19') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer20') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer21') }}</li>
                                            <li> <a href="{{route('exibiteur')}}"
                                        class="block mx-auto text-center w-full bg-primary-500 text-white hover:bg-primary-600 rounded-lg font-semibold p-3 focus:outline-none">Get
                                        this package</a></li>
                                    </ul>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-span-12 sm:col-span-12 md:col-span-6 lg:col-span-4 xl:col-span-4">
                        <div
                            class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-slate-700/40 rounded-md w-full relative">
                            <div class="flex-auto text-center p-8 md:p-14">
                                <h2
                                    class="font-bold text-2xl capitalize tracking-wide text-center my-4 text-gray-800 dark:text-slate-400">
                                    {{ __('messages.pagehoteltransfer22') }}</h2>
                                <div class="text-base font-medium mb-10 sm:mb-8 lg:mb-10"><span
                                        class="flex items-center justify-center"><ins
                                            class="text-5xl tracking-tight text-gray-800 font-normal no-underline mx-3 dark:text-slate-200">14.300</ins><span
                                            class="text-gray-400">/dh</span></span></div>
                                <div class="mb-10 flex flex-col items-center sm:block">
                                    <ul role="list"
                                        class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-1 lg:grid-cols-1 xl:grid-cols-1 gap-x-8 gap-y-4">
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                          - {{ __('messages.pagehoteltransfer23') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer24') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer25') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                          -{{ __('messages.pagehoteltransfer26') }}</li>
                                        <li
                                            class="flex items-center lg:w-64 xl:w-auto text-gray-600 font-semibold text-lg dark:text-slate-500">
                                           - {{ __('messages.pagehoteltransfer27') }}</li>
                                            <li> <a href="{{route('exibiteur')}}"
                                        class="block mx-auto text-center w-full bg-primary-500 text-white hover:bg-primary-600 rounded-lg font-semibold p-3 focus:outline-none">Get
                                        this package</a></li>
                                    </ul>
                                </div>
                                
                            </div>
                        </div>
                    </div> -->
                   
                </div>
            </div>
        </div>
        

 

    @endsection
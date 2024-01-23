<!doctype html>
<html class="scroll-smooth focus:scroll-auto" dir="rtl" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

</head>
<body class="dark bg-gray-900">
    <div id="app">
        <img src="{{Vite::asset('resources/images/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;z-index:-1;" alt="">
        <div class="z-20 overflow-hidden" id="header">
            <nav class="absolute w-full md:w-4/5 left-0 right-0 m-auto z-40 top-0 hidden" id="fade">
                <div class="md:hidden max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-2">
                    <a href="https://flowbite.com/" class="flex items-center space-x-3 rtl:space-x-reverse">
                        <img src="{{Vite::asset('resources/images/logo-128.png')}}" class="h-8" alt="{{env('APP_NAME')}}">
                        <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">{{env('APP_NAME')}}</span>
                    </a>
                    <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                        <button data-collapse-toggle="navbar-sticky" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="navbar-sticky" aria-expanded="false">
                            <span class="sr-only">Open main menu</span>
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 items-center justify-between p-4">
                    <div class="col-span-2 hidden md:block items-center justify-between w-full md:flex md:w-auto" id="navbar-sticky">
                        <ul class="flex flex-col p-4 md:p-0 mt-4 font-medium border border-gray-100 rounded-lg md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 dark:border-gray-700">
                            <li>
                                <a href="#" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4 {{ Request::is('/') ? 'dark:text-red-500' : '' }}">
                                    <svg class="w-5 h-5 ml-2 {{ Request::is('/') ? 'dark:text-red-500' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8v10a1 1 0 0 0 1 1h4v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5h4a1 1 0 0 0 1-1V8M1 10l9-9 9 9"/>
                                    </svg>
                                    صفحه اصلی
                                </a>
                            </li>
                            <li>
                                <a href="#" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4 {{ Request::is('/a') ? 'dark:text-red-500' : '' }}">
                                    <svg class="w-5 h-5 ml-2 {{ Request::is('/a') ? 'dark:text-red-500' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 15a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm0 0h8m-8 0-1-4m9 4a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-9-4h10l2-7H3m2 7L3 4m0 0-.792-3H1"/>
                                    </svg>
                                    فروشگاه
                                </a>
                            </li>
                            <li>
                                <a href="#" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4 {{ Request::is('/c') ? 'dark:text-red-500' : '' }}">
                                    <svg class="w-5 h-5 ml-2 {{ Request::is('/c') ? 'dark:text-red-500' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 18">
                                        <path fill="currentColor" d="M13 5.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0ZM7.565 7.423 4.5 14h11.518l-2.516-3.71L11 13 7.565 7.423Z"/>
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 1H2a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1Z"/>
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0ZM7.565 7.423 4.5 14h11.518l-2.516-3.71L11 13 7.565 7.423Z"/>
                                    </svg>
                                    نمایشگاه ها
                                </a>
                            </li>
                            <li>
                                <a href="#" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4 {{ Request::is('/b') ? 'dark:text-red-500' : '' }}">
                                    <svg class="w-5 h-5 ml-2 {{ Request::is('/b') ? 'dark:text-red-500' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 19">
                                        <path d="M14.5 0A3.987 3.987 0 0 0 11 2.1a4.977 4.977 0 0 1 3.9 5.858A3.989 3.989 0 0 0 14.5 0ZM9 13h2a4 4 0 0 1 4 4v2H5v-2a4 4 0 0 1 4-4Z"/>
                                        <path d="M5 19h10v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2ZM5 7a5.008 5.008 0 0 1 4-4.9 3.988 3.988 0 1 0-3.9 5.859A4.974 4.974 0 0 1 5 7Zm5 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm5-1h-.424a5.016 5.016 0 0 1-1.942 2.232A6.007 6.007 0 0 1 17 17h2a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5ZM5.424 9H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h2a6.007 6.007 0 0 1 4.366-5.768A5.016 5.016 0 0 1 5.424 9Z"/>
                                    </svg>
                                    درباره ما
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="hidden md:flex items-center justify-end">
                        <a href="#" class="mr-8 order-1">
                            <img src="{{Vite::asset('resources/images/logo-128.png')}}" class="h-16" alt="{{env('APP_NAME')}}">
                        </a>
                        <a href="tel:+9821123456" class="relative inline-flex text-white items-center bg-gray-800 rounded-full p-2">
                            <span class="absolute right-0 -top-1 flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                            </span>
                            <svg class="shaking-element w-5 h-5 text-gray-800 dark:text-white order-1 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.344 12.168-1.4-1.4a1.98 1.98 0 0 0-2.8 0l-.7.7a1.98 1.98 0 0 1-2.8 0l-2.1-2.1a1.98 1.98 0 0 1 0-2.8l.7-.7a1.981 1.981 0 0 0 0-2.8l-1.4-1.4a1.828 1.828 0 0 0-2.8 0C-.638 5.323 1.1 9.542 4.78 13.22c3.68 3.678 7.9 5.418 11.564 1.752a1.828 1.828 0 0 0 0-2.804Z"/>
                            </svg>
                            <div class="items-center"> 021-123456 </div>
                        </a>
                    </div>
                </div>
            </nav>


            {{-- <div id="controls-carousel" class="relative w-full pt-24" data-carousel="static">
                <!-- Carousel wrapper -->
                <div class="relative h-dvh-90 overflow-hidden">
                    <!-- Item 1 -->
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <div class="absolute block w-6/12 bg-red -left-12 p-4 pl-36 z-20 m-auto -top-80 bottom-0 h-2">
                            <h4 class="text-2xl mb-2 font-bold dark:text-white"> فروشگاه آشکار آتش </h4>
                            <p>
                                شرکت آشکار آتش با بیش از 45 سال تجربه در زمینه فروش کپسول های آتشنشانی و خدمات مربوطه... لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از طراحان گرافیک است، چاپگرها و متون بلکه
                                روزنامه و مجله در ستون و سطرآنچنان که لازم است.
                            </p>
                            <hr class="w-48 h-1 mx-auto my-4 bg-gray-100 border-0 rounded md:my-10 dark:bg-gray-700">
                            <p class="text-gray-400">
                                هم اکنون می توانید با مراجعه به فروشگاه ما , از بین بیش از 37 محصول مختلف , محصول مورد نظر خود را خریداری کنید
                            </p>
                            <div class="text-center mt-8 animate-bounce">
                                <button type="button" class="px-5 py-2.5 text-sm font-medium text-white inline-flex items-center bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 rounded-full text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                                    <svg class="w-3.5 h-3.5 me-2 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 15a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm0 0h8m-8 0-1-4m9 4a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-9-4h10l2-7H3m2 7L3 4m0 0-.792-3H1"/>
                                    </svg>
                                    رفتن به فروشگاه
                                </button>
                            </div>
                        </div>
                        <div class="absolute block bg-gray-900 w-2/12 h-full z-10 -skew-x-12 -left-64 right-0 m-auto"></div>
                        <img src="https://flowbite.com/docs/images/carousel/carousel-1.svg" class="absolute block w-7/12 h-full" alt="...">
                    </div>
                    <!-- Item 2 -->
                    <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                        <div class="absolute block w-6/12 bg-red -left-12 p-4 pl-36 z-20 m-auto -top-80 bottom-0 h-2">
                            <h4 class="text-2xl mb-2 font-bold dark:text-white"> تماس با ما </h4>
                            <p>
                                درصورتی که تمایل به تماس تلفنی و یا مراجعه حضوری دارید می توانید از طریق راه های ارتباطی زیر اقدام کنید.
                            </p>
                            <p>
                                <div class="inline-flex mt-8">
                                    <svg class="w-6 h-6 text-gray-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 21">
                                        <g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M8 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                                        <path d="M13.8 12.938h-.01a7 7 0 1 0-11.465.144h-.016l.141.17c.1.128.2.252.3.372L8 20l5.13-6.248c.193-.209.373-.429.54-.66l.13-.154Z"/>
                                        </g>
                                    </svg>
                                    آدرس:
                                    تهران -خیابان دماوند - ایستگاه بی آرتی ابوریحان - نبش کوچه تیموری - پلاک 406 - واحد 7
                                </div>
                                <br>
                                <div class="inline-flex mb-4">
                                    <svg class="w-4 h-4 text-gray-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 19 18">
                                        <path d="M18 13.446a3.02 3.02 0 0 0-.946-1.985l-1.4-1.4a3.054 3.054 0 0 0-4.218 0l-.7.7a.983.983 0 0 1-1.39 0l-2.1-2.1a.983.983 0 0 1 0-1.389l.7-.7a2.98 2.98 0 0 0 0-4.217l-1.4-1.4a2.824 2.824 0 0 0-4.218 0c-3.619 3.619-3 8.229 1.752 12.979C6.785 16.639 9.45 18 11.912 18a7.175 7.175 0 0 0 5.139-2.325A2.9 2.9 0 0 0 18 13.446Z"/>
                                    </svg>
                                    دفتر مرکزی:
                                    <span class="mr-2 ltr"> 021-77400417 </span>
                                </div>
                                <br>
                                <div class="inline-flex mb-4">
                                    <svg class="w-4 h-4 text-gray-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 19 18">
                                        <path d="M18 13.446a3.02 3.02 0 0 0-.946-1.985l-1.4-1.4a3.054 3.054 0 0 0-4.218 0l-.7.7a.983.983 0 0 1-1.39 0l-2.1-2.1a.983.983 0 0 1 0-1.389l.7-.7a2.98 2.98 0 0 0 0-4.217l-1.4-1.4a2.824 2.824 0 0 0-4.218 0c-3.619 3.619-3 8.229 1.752 12.979C6.785 16.639 9.45 18 11.912 18a7.175 7.175 0 0 0 5.139-2.325A2.9 2.9 0 0 0 18 13.446Z"/>
                                    </svg>
                                    مدیر داخلی:
                                    <span class="mr-2 ltr"> 09120242924 </span>
                                </div>
                                <br>
                                <div class="inline-flex mb-4">
                                    <svg class="w-4 h-4 text-gray-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 19 18">
                                        <path d="M18 13.446a3.02 3.02 0 0 0-.946-1.985l-1.4-1.4a3.054 3.054 0 0 0-4.218 0l-.7.7a.983.983 0 0 1-1.39 0l-2.1-2.1a.983.983 0 0 1 0-1.389l.7-.7a2.98 2.98 0 0 0 0-4.217l-1.4-1.4a2.824 2.824 0 0 0-4.218 0c-3.619 3.619-3 8.229 1.752 12.979C6.785 16.639 9.45 18 11.912 18a7.175 7.175 0 0 0 5.139-2.325A2.9 2.9 0 0 0 18 13.446Z"/>
                                    </svg>
                                    مدیر فروش و بازرگانی:
                                    <span class="mr-2 ltr"> 09356446125 </span>
                                </div>
                            </p>
                            <div class="mt-8">
                                <button type="button" class="px-5 py-2.5 text-sm font-medium text-white me-2 inline-flex items-center bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 rounded-full text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">
                                    <svg class="animated-element w-3.5 h-3.5 me-2 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 21">
                                        <g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M8 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                                        <path d="M13.8 12.938h-.01a7 7 0 1 0-11.465.144h-.016l.141.17c.1.128.2.252.3.372L8 20l5.13-6.248c.193-.209.373-.429.54-.66l.13-.154Z"/>
                                        </g>
                                    </svg>
                                    مشاهده نقشه
                                </button>
                                <button type="button" class="px-5 py-2.5 text-sm font-medium text-white inline-flex items-center bg-green-700 hover:bg-gray-800 focus:ring-4 focus:outline-none focus:ring-gray-300 rounded-full text-center dark:bg-gray-600 dark:hover:bg-gray-700 dark:focus:ring-gray-800">
                                    <svg class="shaking-element w-3.5 h-3.5 me-2 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.344 12.168-1.4-1.4a1.98 1.98 0 0 0-2.8 0l-.7.7a1.98 1.98 0 0 1-2.8 0l-2.1-2.1a1.98 1.98 0 0 1 0-2.8l.7-.7a1.981 1.981 0 0 0 0-2.8l-1.4-1.4a1.828 1.828 0 0 0-2.8 0C-.638 5.323 1.1 9.542 4.78 13.22c3.68 3.678 7.9 5.418 11.564 1.752a1.828 1.828 0 0 0 0-2.804Z"/>
                                    </svg>
                                    درخواست مشاوره
                                </button>
                            </div>
                        </div>
                        <div class="absolute block bg-gray-900 w-2/12 h-full z-10 -skew-x-12 -left-64 right-0 m-auto"></div>
                        <img src="{{Vite::asset('resources/images/contact.jpg')}}" class="absolute block w-7/12 h-full" alt="...">
                    </div>
                </div>
                <!-- Slider controls -->
                <button type="button" class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-prev>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                        <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
                        </svg>
                        <span class="sr-only">Previous</span>
                    </span>
                </button>
                <button type="button" class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none" data-carousel-next>
                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                        <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                        </svg>
                        <span class="sr-only">Next</span>
                    </span>
                </button>
            </div> --}}
        </div>

        <main class="py-14 pt-0">
            @yield('content')
        </main>




        <footer class="bg-white dark:bg-gray-900 mx-auto w-full max-w-screen-xl p-4 py-6 lg:py-8">

            <hr class="my-6 border-gray-200 sm:mx-auto dark:border-gray-700 lg:my-8" />
            <div class="sm:flex sm:items-center sm:justify-between">
                <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">© 2024 تمامی حقوق برای <a href="#" class="hover:underline">آشکار آتش</a> محفوظ است.
                </span>
                <div class="flex mt-4 sm:justify-center sm:mt-0">
                    <a href="#telegram" target="_blank" class="inline-flex mb-4">
                        <svg class="rotate-45 w-4 h-4 ml-2 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                            <path d="m17.914 18.594-8-18a1 1 0 0 0-1.828 0l-8 18a1 1 0 0 0 1.157 1.376L8 18.281V9a1 1 0 0 1 2 0v9.281l6.758 1.689a1 1 0 0 0 1.156-1.376Z" />
                        </svg>
                    </a>
                    <a href="#rubika" target="_blank" class="inline-flex mb-4">
                        <img src="{{Vite::asset('resources/images/rubika-icon.png')}}" class="w-6" alt="">
                    </a>
                    <a href="#whatsapp" target="_blank" class="inline-flex mb-4">
                        <img src="{{Vite::asset('resources/images/whatsapp-icon.png')}}" class="w-6" alt="">
                    </a>
                </div>
            </div>
            </div>
        </footer>

    </div>
</body>
</html>

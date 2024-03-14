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
<body class="dark bg-neutral-900">
    <div class="loader-wrapper bg-neutral-900 text-center">
        <div class="loader">
            <!-- Your logo goes here -->
            {{-- <img src="{{Vite::asset('resources/images/logo.png')}}" class="animate-pulse" alt="Website Logo"> --}}
            <img src="{{Vite::asset('resources/images/logo-mixed.png')}}" class="w-8/12 m-auto" alt="Website Logo 1">
            {{-- <img src="{{Vite::asset('resources/images/aka-logo.png')}}" width="196px" class="m-auto mt-4" alt="Website Logo 2"> --}}
            <!-- Loading bar -->
            <div class="md:w-96 w-48 relative m-auto">
                <div class="loading-bar"></div>
            </div>
        </div>
    </div>
    <div id="app">
        @if (Route::is('home'))
            <img src="{{Vite::asset('resources/images/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;z-index:-1;" alt="">
        @endif
        <div class="z-20 overflow-hidden" id="header">
            <nav class="absolute w-full md:w-4/5 left-0 right-0 m-auto z-40 top-0 hidden" id="fade">
                <div class="md:hidden max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-2">
                    <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
                        <img src="{{Vite::asset('resources/images/logo.png')}}" class="md:h-8 h-16" alt="{{env('APP_NAME')}}">
                    </a>
                    <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                        <button data-collapse-toggle="navbar-sticky" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-neutral-500 rounded-lg md:hidden hover:bg-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-200 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:focus:ring-neutral-600" aria-controls="navbar-sticky" aria-expanded="false">
                            <span class="sr-only">Open main menu</span>
                            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 items-center justify-between p-4">
                    <div class="col-span-2 hidden md:block items-center justify-between w-full md:flex md:w-auto" id="navbar-sticky">
                        <ul class="flex flex-col p-4 bg-neutral-800 md:bg-transparent md:p-0 mt-4 font-medium border border-neutral-100 rounded-lg md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 dark:border-neutral-700">
                            <li>
                                <a href="{{route('home')}}" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4 {{ Route::is('home') ? 'dark:text-red-500' : '' }}">
                                    <svg class="w-5 h-5 ml-2 {{ Request::is('/') ? 'dark:text-red-500' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8v10a1 1 0 0 0 1 1h4v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5h4a1 1 0 0 0 1-1V8M1 10l9-9 9 9"/>
                                    </svg>
                                    صفحه اصلی
                                </a>
                            </li>
                            <li>
                                <a href="{{route('shop')}}" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4 {{ Route::is('shop') ? 'dark:text-red-500' : '' }}">
                                    <svg class="w-5 h-5 ml-2 {{ Request::is('/a') ? 'dark:text-red-500' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 15a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm0 0h8m-8 0-1-4m9 4a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-9-4h10l2-7H3m2 7L3 4m0 0-.792-3H1"/>
                                    </svg>
                                    فروشگاه
                                </a>
                            </li>
                            <li>
                                <a href="./#aboutus" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4">
                                    <svg class="w-5 h-5 ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 19">
                                        <path d="M14.5 0A3.987 3.987 0 0 0 11 2.1a4.977 4.977 0 0 1 3.9 5.858A3.989 3.989 0 0 0 14.5 0ZM9 13h2a4 4 0 0 1 4 4v2H5v-2a4 4 0 0 1 4-4Z"/>
                                        <path d="M5 19h10v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2ZM5 7a5.008 5.008 0 0 1 4-4.9 3.988 3.988 0 1 0-3.9 5.859A4.974 4.974 0 0 1 5 7Zm5 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm5-1h-.424a5.016 5.016 0 0 1-1.942 2.232A6.007 6.007 0 0 1 17 17h2a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5ZM5.424 9H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h2a6.007 6.007 0 0 1 4.366-5.768A5.016 5.016 0 0 1 5.424 9Z"/>
                                    </svg>
                                    درباره ما
                                </a>
                            </li>
                            <li>
                                <a href="./#gallery" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4">
                                    <svg class="w-5 h-5 ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 18">
                                        <path fill="currentColor" d="M13 5.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0ZM7.565 7.423 4.5 14h11.518l-2.516-3.71L11 13 7.565 7.423Z"/>
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 1H2a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1Z"/>
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0ZM7.565 7.423 4.5 14h11.518l-2.516-3.71L11 13 7.565 7.423Z"/>
                                    </svg>
                                    نمایشگاه ها
                                </a>
                            </li>
                            <li>
                                <a href="./#contactus" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4">
                                    <svg class="w-5 h-5 ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 18">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13v-3a9 9 0 1 0-18 0v3m2-3h3v7H3a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2Zm11 0h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-3v-7Z"/>
                                    </svg>
                                    تماس با ما
                                </a>
                            </li>
                            @auth
                                <li>
                                    <span class="text-neutral-400 py-2 inline-flex text-xl"> / </span>
                                </li>
                                <li>
                                    <a href="{{route('admin.product.index')}}" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4 {{ Request::is('/b') ? 'dark:text-red-500' : '' }}">
                                        <svg class="w-5 h-5 ml-2 {{ Request::is('/b') ? 'dark:text-red-500' : '' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>

                                        پنل مدیریت
                                    </a>
                                </li>
                                <li>
                                    <a class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 ml-2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                                        </svg>
                                        خروج
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            @endauth
                        </ul>
                    </div>
                    <div class="hidden md:flex items-center justify-end">
                        <a href="#" class="mr-8 order-1">
                            <img src="{{Vite::asset('resources/images/logo.png')}}" class="h-16" alt="{{env('APP_NAME')}}">
                        </a>
                        <a href="tel:+9821123456" class="relative inline-flex text-white items-center bg-neutral-800 rounded-full p-2">
                            <span class="absolute right-0 -top-1 flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                            </span>
                            <svg class="shaking-element w-5 h-5 text-neutral-800 dark:text-white order-1 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.344 12.168-1.4-1.4a1.98 1.98 0 0 0-2.8 0l-.7.7a1.98 1.98 0 0 1-2.8 0l-2.1-2.1a1.98 1.98 0 0 1 0-2.8l.7-.7a1.981 1.981 0 0 0 0-2.8l-1.4-1.4a1.828 1.828 0 0 0-2.8 0C-.638 5.323 1.1 9.542 4.78 13.22c3.68 3.678 7.9 5.418 11.564 1.752a1.828 1.828 0 0 0 0-2.804Z"/>
                            </svg>
                            <div class="items-center"> 021-77400417 </div>
                        </a>
                    </div>
                </div>
            </nav>
        </div>

        <nav class="secondNav bg-neutral-800 shadow-md fixed z-20 w-full md:rounded-full md:w-4/5 left-0 right-0 m-auto top-0">
            <div class="md:hidden max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-2">
                <a href="https://flowbite.com/" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <img src="{{Vite::asset('resources/images/logo.png')}}" width="148px" alt="{{env('APP_NAME')}}">
                </a>
                <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                    <button data-collapse-toggle="navbar-fixed" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-neutral-500 rounded-lg md:hidden hover:bg-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-200 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:focus:ring-neutral-600" aria-controls="navbar-sticky" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 items-center justify-between p-4">
                <div class="col-span-2 hidden md:block items-center justify-between w-full md:flex md:w-auto" id="navbar-fixed">
                    <ul class="flex flex-col p-4 md:p-0 mt-4 font-medium border border-neutral-100 rounded-lg md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 dark:border-neutral-700">
                        <li>
                            <a href="#" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4 {{ Route::is('home') ? 'dark:text-red-500' : '' }}">
                                <svg class="w-5 h-5 ml-2 {{ Route::is('home') ? 'dark:text-red-500' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8v10a1 1 0 0 0 1 1h4v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5h4a1 1 0 0 0 1-1V8M1 10l9-9 9 9"/>
                                </svg>
                                صفحه اصلی
                            </a>
                        </li>
                        <li>
                            <a href="{{route('shop')}}" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4 {{ Route::is('shop') ? 'dark:text-red-500' : '' }}">
                                <svg class="w-5 h-5 ml-2 {{ Route::is('shop') ? 'dark:text-red-500' : '' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 15a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm0 0h8m-8 0-1-4m9 4a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-9-4h10l2-7H3m2 7L3 4m0 0-.792-3H1"/>
                                </svg>
                                فروشگاه
                            </a>
                        </li>
                        <li>
                            <a href="./#aboutus" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4">
                                <svg class="w-5 h-5 ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 19">
                                    <path d="M14.5 0A3.987 3.987 0 0 0 11 2.1a4.977 4.977 0 0 1 3.9 5.858A3.989 3.989 0 0 0 14.5 0ZM9 13h2a4 4 0 0 1 4 4v2H5v-2a4 4 0 0 1 4-4Z"/>
                                    <path d="M5 19h10v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2ZM5 7a5.008 5.008 0 0 1 4-4.9 3.988 3.988 0 1 0-3.9 5.859A4.974 4.974 0 0 1 5 7Zm5 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm5-1h-.424a5.016 5.016 0 0 1-1.942 2.232A6.007 6.007 0 0 1 17 17h2a1 1 0 0 0 1-1v-2a5.006 5.006 0 0 0-5-5ZM5.424 9H5a5.006 5.006 0 0 0-5 5v2a1 1 0 0 0 1 1h2a6.007 6.007 0 0 1 4.366-5.768A5.016 5.016 0 0 1 5.424 9Z"/>
                                </svg>
                                درباره ما
                            </a>
                        </li>
                        <li>
                            <a href="./#gallery" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4">
                                <svg class="w-5 h-5 ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 18">
                                    <path fill="currentColor" d="M13 5.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0ZM7.565 7.423 4.5 14h11.518l-2.516-3.71L11 13 7.565 7.423Z"/>
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 1H2a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1Z"/>
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0ZM7.565 7.423 4.5 14h11.518l-2.516-3.71L11 13 7.565 7.423Z"/>
                                </svg>
                                نمایشگاه ها
                            </a>
                        </li>
                        <li>
                            <a href="./#contactus" class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4">
                                <svg class="w-5 h-5 ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 18">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13v-3a9 9 0 1 0-18 0v3m2-3h3v7H3a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2Zm11 0h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-3v-7Z"/>
                                </svg>
                                تماس با ما
                            </a>
                        </li>
                        @auth
                            <li>
                                <span class="text-neutral-400 py-2 inline-flex text-xl"> / </span>
                            </li>
                            <li>
                                <a class="transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 ml-2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                                    </svg>
                                    خروج
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        @endauth
                    </ul>
                </div>
                <div class="hidden md:flex items-center justify-end">
                    <a href="#" class="mr-8 order-1">
                        <img src="{{Vite::asset('resources/images/logo.png')}}" class="h-16" alt="{{env('APP_NAME')}}">
                    </a>
                    <a href="tel:+9821123456" class="relative inline-flex text-white items-center bg-neutral-800 rounded-full p-2">
                        <span class="absolute right-0 -top-1 flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                        </span>
                        <svg class="shaking-element w-5 h-5 text-neutral-800 dark:text-white order-1 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m16.344 12.168-1.4-1.4a1.98 1.98 0 0 0-2.8 0l-.7.7a1.98 1.98 0 0 1-2.8 0l-2.1-2.1a1.98 1.98 0 0 1 0-2.8l.7-.7a1.981 1.981 0 0 0 0-2.8l-1.4-1.4a1.828 1.828 0 0 0-2.8 0C-.638 5.323 1.1 9.542 4.78 13.22c3.68 3.678 7.9 5.418 11.564 1.752a1.828 1.828 0 0 0 0-2.804Z"/>
                        </svg>
                        <div class="items-center"> 021-77400417 </div>
                    </a>
                </div>
            </div>
        </nav>

        <main class="py-14 pt-0">
            @yield('content')
        </main>




        {{-- <footer class="bg-white dark:bg-neutral-900 mx-auto w-full max-w-screen-xl p-4 py-6 lg:py-8">

            <hr class="my-6 border-neutral-200 sm:mx-auto dark:border-neutral-700 lg:my-8" />
            <div class="sm:flex sm:items-center sm:justify-between">
                <span class="text-sm text-neutral-500 sm:text-center dark:text-neutral-400">© 2024 تمامی حقوق برای <a href="#" class="hover:underline">آشکار آتش</a> محفوظ است.
                </span>
                <div class="flex mt-4 sm:justify-center sm:mt-0">
                    <a href="#telegram" target="_blank" class="inline-flex mb-4">
                        <svg class="rotate-45 w-4 h-4 ml-2 text-neutral-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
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
        </footer> --}}

        <div class="footer bg-neutral-800">
            <div class="container-fluid">
                <div class="grid md:grid-cols-6 grid-cols-1 gap-4">
                    <div class="md:col-span-2">
                        <div class="footer-title">
                        <span> دسترسی سریع </span>
                        </div>
                        <ul class="footer-list">
                        <li>
                            <a href="#" class="inline-flex">
                                <svg class="w-4 h-4 my-auto mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.2 9.8a3.4 3.4 0 0 0-4.8 0L5 13.2A3.4 3.4 0 0 0 9.8 18l.3-.3m-.3-4.5a3.4 3.4 0 0 0 4.8 0L18 9.8A3.4 3.4 0 0 0 13.2 5l-1 1"/>
                                </svg>
                                <span> لینک 1 </span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="inline-flex">
                                <svg class="w-4 h-4 my-auto mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.2 9.8a3.4 3.4 0 0 0-4.8 0L5 13.2A3.4 3.4 0 0 0 9.8 18l.3-.3m-.3-4.5a3.4 3.4 0 0 0 4.8 0L18 9.8A3.4 3.4 0 0 0 13.2 5l-1 1"/>
                                </svg>
                                <span> لینک 2 </span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="inline-flex">
                                <svg class="w-4 h-4 my-auto mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.2 9.8a3.4 3.4 0 0 0-4.8 0L5 13.2A3.4 3.4 0 0 0 9.8 18l.3-.3m-.3-4.5a3.4 3.4 0 0 0 4.8 0L18 9.8A3.4 3.4 0 0 0 13.2 5l-1 1"/>
                                </svg>
                                <span> لینک 3 </span>
                            </a>
                        </li>
                        </ul>
                    </div>
                    <div class="md:col-span-2">
                        <div class="footer-title">
                            <span> لینک های مفید </span>
                        </div>
                        <ul class="footer-list">
                        <li>
                            <a href="#" class="inline-flex">
                                <svg class="w-4 h-4 my-auto mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.2 9.8a3.4 3.4 0 0 0-4.8 0L5 13.2A3.4 3.4 0 0 0 9.8 18l.3-.3m-.3-4.5a3.4 3.4 0 0 0 4.8 0L18 9.8A3.4 3.4 0 0 0 13.2 5l-1 1"/>
                                </svg>
                                <span> لینک 1 </span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="inline-flex">
                                <svg class="w-4 h-4 my-auto mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.2 9.8a3.4 3.4 0 0 0-4.8 0L5 13.2A3.4 3.4 0 0 0 9.8 18l.3-.3m-.3-4.5a3.4 3.4 0 0 0 4.8 0L18 9.8A3.4 3.4 0 0 0 13.2 5l-1 1"/>
                                </svg>
                                <span> لینک 2 </span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="inline-flex">
                                <svg class="w-4 h-4 my-auto mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.2 9.8a3.4 3.4 0 0 0-4.8 0L5 13.2A3.4 3.4 0 0 0 9.8 18l.3-.3m-.3-4.5a3.4 3.4 0 0 0 4.8 0L18 9.8A3.4 3.4 0 0 0 13.2 5l-1 1"/>
                                </svg>
                                <span> لینک 3 </span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="inline-flex">
                                <svg class="w-4 h-4 my-auto mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.2 9.8a3.4 3.4 0 0 0-4.8 0L5 13.2A3.4 3.4 0 0 0 9.8 18l.3-.3m-.3-4.5a3.4 3.4 0 0 0 4.8 0L18 9.8A3.4 3.4 0 0 0 13.2 5l-1 1"/>
                                </svg>
                                <span> لینک 4 </span>
                            </a>
                        </li>
                        </ul>
                    </div>
                    <div class="md:col-end-7 inline-flex">
                        <div class="item w-64 p-6 rounded-lg m-auto"> <img src="{{Vite::asset('resources/images/standard.png')}}" alt="p1"> </div>
                        <div class="item w-64 p-6 rounded-lg m-auto"> <img src="{{Vite::asset('resources/images/firelogo.png')}}" alt="p1"> </div>
                    </div>
                </div>
                <br>
                <div class="w-full bg-neutral-900 rounded-full p-2.5 text-center">
                    طراحی توسط
                    <a href="https://t.me/AlirezaTiG3R" target="_blank" class="text-red-500">Reysa</a>.
                    تمامی حقوق محفوظ است.
                </div>
            </div>
        </div>


    </div>

    <a href="#top" class="backToTop bg-neutral-600 rounded-full p-4">
        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/>
        </svg>
    </a>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Simulate loading progress
            let progress = 0;
            let loadingBar = document.querySelector(".loading-bar");

            let interval = setInterval(function () {
                progress += 1;
                loadingBar.style.width = progress + "%";

                // When loading is complete
                if (progress >= 100) {
                    clearInterval(interval);
                    // Hide loader and display content
                    document.querySelector(".loader-wrapper").style.opacity = "0";
                    setTimeout(function () {
                        document.querySelector(".loader-wrapper").style.display = "none";
                        // You can display your content here or redirect to another page
                    }, 500); // Adjust delay (milliseconds)
                    // You can display your content here or redirect to another page
                }
            }, 1); // Adjust loading speed (milliseconds)
        });
    </script>
</body>
</html>

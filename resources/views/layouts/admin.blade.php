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


    <nav class="fixed top-0 z-50 w-full bg-white border-b border-neutral-200 dark:bg-neutral-800 dark:border-neutral-700">
        <div class="px-3 py-3 lg:px-5 lg:pl-3">
            <div class="flex items-center justify-between">
            <div class="flex items-center justify-start rtl:justify-end">
                <button data-drawer-target="logo-sidebar" data-drawer-toggle="logo-sidebar" aria-controls="logo-sidebar" type="button" class="inline-flex items-center p-2 text-sm text-neutral-500 rounded-lg sm:hidden hover:bg-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-200 dark:text-neutral-400 dark:hover:bg-neutral-700 dark:focus:ring-neutral-600">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path>
                    </svg>
                </button>
                <a href="#" class="flex ms-2 md:me-24">
                    <img src="{{Vite::asset('resources/images/logo.png')}}" class="h-16 me-3" alt="{{env('APP_NAME')}}">
                </a>
            </div>
            <div class="flex items-center">
                <div class="flex items-center ms-3">
                    <div>
                        <a class="inline-flex py-2 px-2 text-white rounded dark:hover:text-red-500 p-4" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 ml-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                            </svg>
                            خروج
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <aside id="logo-sidebar" class="fixed top-0 right-0 z-40 w-64 h-screen pt-24 transition-transform translate-x-full bg-white border-r border-neutral-200 sm:translate-x-0 dark:bg-neutral-800 dark:border-neutral-700" aria-label="Sidebar">
        <div class="h-full px-3 pb-4 overflow-y-auto bg-white dark:bg-neutral-800">
            <ul class="space-y-2 font-medium">
                <li>
                    <a href="{{route('home')}}" target="_blank" class="flex items-center p-2 rounded-lg text-white hover:bg-neutral-700 group">
                        <svg class="flex-shrink-0 w-5 h-5 transition duration-75 text-neutral-400 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        <span class="ms-3"> صفحه اصلی </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('admin.category.index')}}" class="flex items-center p-2 rounded-lg text-white hover:bg-neutral-700 group {{Route::is('admin.category*') ? 'bg-neutral-700' : ''}}">
                        <svg class="flex-shrink-0 w-5 h-5 transition duration-75 text-neutral-400 group-hover:text-white {{Route::is('admin.category*') ? 'text-white' : ''}}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap"> دسته بندی </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('admin.product.index')}}" class="flex items-center p-2 rounded-lg text-white hover:bg-neutral-700 group {{Route::is('admin.product*') ? 'bg-neutral-700' : ''}}">
                        <svg class="flex-shrink-0 w-5 h-5 transition duration-75 text-neutral-400 group-hover:text-white {{Route::is('admin.product*') ? 'text-white' : ''}}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 18">
                            <path d="M6.143 0H1.857A1.857 1.857 0 0 0 0 1.857v4.286C0 7.169.831 8 1.857 8h4.286A1.857 1.857 0 0 0 8 6.143V1.857A1.857 1.857 0 0 0 6.143 0Zm10 0h-4.286A1.857 1.857 0 0 0 10 1.857v4.286C10 7.169 10.831 8 11.857 8h4.286A1.857 1.857 0 0 0 18 6.143V1.857A1.857 1.857 0 0 0 16.143 0Zm-10 10H1.857A1.857 1.857 0 0 0 0 11.857v4.286C0 17.169.831 18 1.857 18h4.286A1.857 1.857 0 0 0 8 16.143v-4.286A1.857 1.857 0 0 0 6.143 10Zm10 0h-4.286A1.857 1.857 0 0 0 10 11.857v4.286c0 1.026.831 1.857 1.857 1.857h4.286A1.857 1.857 0 0 0 18 16.143v-4.286A1.857 1.857 0 0 0 16.143 10Z"/>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap"> محصولات </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('admin.brand.index')}}" class="flex items-center p-2 rounded-lg text-white hover:bg-neutral-700 group {{Route::is('admin.brand*') ? 'bg-neutral-700' : ''}}">
                        <svg class="flex-shrink-0 w-5 h-5 transition duration-75 text-neutral-400 group-hover:text-white {{Route::is('admin.brand*') ? 'text-white' : ''}}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13.8 4.2a2 2 0 0 0-3.6 0L8.4 8.4l-4.6.3a2 2 0 0 0-1.1 3.5l3.5 3-1 4.4c-.5 1.7 1.4 3 2.9 2.1l3.9-2.3 3.9 2.3c1.5 1 3.4-.4 3-2.1l-1-4.4 3.4-3a2 2 0 0 0-1.1-3.5l-4.6-.3-1.8-4.2Z"/>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap"> برند </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('admin.gallery.index')}}" class="flex items-center p-2 rounded-lg text-white hover:bg-neutral-700 group {{Route::is('admin.gallery*') ? 'bg-neutral-700' : ''}}">
                        <svg class="flex-shrink-0 w-5 h-5 transition duration-75 text-neutral-400 group-hover:text-white {{Route::is('admin.gallery*') ? 'text-white' : ''}}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap"> گالری </span>
                    </a>
                </li>
                <li>
                    <a href="{{route('admin.variable.index')}}" class="flex items-center p-2 rounded-lg text-white hover:bg-neutral-700 group {{Route::is('admin.variable*') ? 'bg-neutral-700' : ''}}">
                        <svg class="flex-shrink-0 w-5 h-5 transition duration-75 text-neutral-400 group-hover:text-white {{Route::is('admin.variable*') ? 'text-white' : ''}}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.213 9.787a3.391 3.391 0 0 0-4.795 0l-3.425 3.426a3.39 3.39 0 0 0 4.795 4.794l.321-.304m-.321-4.49a3.39 3.39 0 0 0 4.795 0l3.424-3.426a3.39 3.39 0 0 0-4.794-4.795l-1.028.961"/>
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap"> لینک ها </span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <main class="p-4 sm:mr-64 mt-20">
        @yield('content')
    </main>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>

</html>

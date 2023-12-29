@extends('layouts.app')

@section('content')
<div class="container mx-auto md:px-72 p-2">
    <div id="default-carousel" class="relative w-full" data-carousel="slide">
        <!-- Carousel wrapper -->
        <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
            <!-- Item 1 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="{{Vite::asset('resources/images/carousel-1.svg')}}" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
            </div>
            <!-- Item 2 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="{{Vite::asset('resources/images/carousel-2.svg')}}" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
            </div>
            <!-- Item 3 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="{{Vite::asset('resources/images/carousel-3.svg')}}" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
            </div>
            <!-- Item 4 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="{{Vite::asset('resources/images/carousel-4.svg')}}" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
            </div>
            <!-- Item 5 -->
            <div class="hidden duration-700 ease-in-out" data-carousel-item>
                <img src="{{Vite::asset('resources/images/carousel-5.svg')}}" class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2" alt="...">
            </div>
        </div>
        <!-- Slider indicators -->
        <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3 rtl:space-x-reverse">
            <button type="button" class="w-3 h-3 rounded-full" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></button>
            <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
            <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
            <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 4" data-carousel-slide-to="3"></button>
            <button type="button" class="w-3 h-3 rounded-full" aria-current="false" aria-label="Slide 5" data-carousel-slide-to="4"></button>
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
    </div>

    <br>

    <section class="bg-white dark:bg-gray-900 bg-[url('https://flowbite.s3.amazonaws.com/docs/jumbotron/hero-pattern.svg')] dark:bg-[url('https://flowbite.s3.amazonaws.com/docs/jumbotron/hero-pattern-dark.svg')]">
        <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16 z-10 relative">
            <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-gray-900 md:text-5xl lg:text-6xl dark:text-white">
                {{env('APP_NAME')}}
            </h1>
            <p class="mb-8 text-lg font-normal text-gray-500 lg:text-xl sm:px-16 lg:px-48 dark:text-gray-200">
                متن توضیحات شرکت آشکار آتش در این مکان قرار می گیرد و این متن توسط نماینده شرکت برای طراح باید ارسال شود.
                متن توضیحات شرکت آشکار آتش در این مکان قرار می گیرد و این متن توسط نماینده شرکت برای طراح باید ارسال شود.
            </p>
        </div>
        <div class="bg-gradient-to-b from-red-50 to-transparent dark:from-red-900 w-full h-full absolute top-0 left-0 z-0"></div>
    </section>

</div>


<div class="container mx-auto p-2">
    <div class="inline-flex items-center justify-center text-3xl text-white mb-4">
        <svg class="w-6 h-6 text-gray-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 21 20">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m11.479 1.712 2.367 4.8a.532.532 0 0 0 .4.292l5.294.769a.534.534 0 0 1 .3.91l-3.83 3.735a.534.534 0 0 0-.154.473l.9 5.272a.535.535 0 0 1-.775.563l-4.734-2.49a.536.536 0 0 0-.5 0l-4.73 2.487a.534.534 0 0 1-.775-.563l.9-5.272a.534.534 0 0 0-.154-.473L2.158 8.48a.534.534 0 0 1 .3-.911l5.294-.77a.532.532 0 0 0 .4-.292l2.367-4.8a.534.534 0 0 1 .96.004Z"/>
        </svg>
        پرفروش ترین محصولات
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 place-items-center">


        <div class="w-full max-w-sm bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <a href="#">
                <img class="p-8 rounded-t-lg" src="{{Vite::asset('resources/images/p1.png')}}" alt="product image" />
            </a>
            <div class="px-5 pb-5">
                <a href="#">
                    <h5 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white text-center mb-4"> کپسول شماره 1 </h5>
                </a>
                <div class="flex items-center justify-center">
                    <button type="button" class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center me-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                        <svg class="w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 21">
                            <path d="M15 12a1 1 0 0 0 .962-.726l2-7A1 1 0 0 0 17 3H3.77L3.175.745A1 1 0 0 0 2.208 0H1a1 1 0 0 0 0 2h.438l.6 2.255v.019l2 7 .746 2.986A3 3 0 1 0 9 17a2.966 2.966 0 0 0-.184-1h2.368c-.118.32-.18.659-.184 1a3 3 0 1 0 3-3H6.78l-.5-2H15Z"/>
                        </svg>
                        خرید و ثبت سفارش
                    </button>
                </div>
            </div>
        </div>

        <div class="w-full max-w-sm bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <a href="#">
                <img class="p-8 rounded-t-lg" src="{{Vite::asset('resources/images/p2.png')}}" alt="product image" />
            </a>
            <div class="px-5 pb-5">
                <a href="#">
                    <h5 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white text-center mb-4"> کپسول شماره 2 </h5>
                </a>
                <div class="flex items-center justify-center">
                    <button type="button" class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center me-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                        <svg class="w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 21">
                            <path d="M15 12a1 1 0 0 0 .962-.726l2-7A1 1 0 0 0 17 3H3.77L3.175.745A1 1 0 0 0 2.208 0H1a1 1 0 0 0 0 2h.438l.6 2.255v.019l2 7 .746 2.986A3 3 0 1 0 9 17a2.966 2.966 0 0 0-.184-1h2.368c-.118.32-.18.659-.184 1a3 3 0 1 0 3-3H6.78l-.5-2H15Z"/>
                        </svg>
                        خرید و ثبت سفارش
                    </button>
                </div>
            </div>
        </div>

        <div class="w-full max-w-sm bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <a href="#">
                <img class="p-8 rounded-t-lg" src="{{Vite::asset('resources/images/p3.png')}}" alt="product image" />
            </a>
            <div class="px-5 pb-5">
                <a href="#">
                    <h5 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white text-center mb-4"> کپسول شماره 3 </h5>
                </a>
                <div class="flex items-center justify-center">
                    <button type="button" class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center me-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                        <svg class="w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 21">
                            <path d="M15 12a1 1 0 0 0 .962-.726l2-7A1 1 0 0 0 17 3H3.77L3.175.745A1 1 0 0 0 2.208 0H1a1 1 0 0 0 0 2h.438l.6 2.255v.019l2 7 .746 2.986A3 3 0 1 0 9 17a2.966 2.966 0 0 0-.184-1h2.368c-.118.32-.18.659-.184 1a3 3 0 1 0 3-3H6.78l-.5-2H15Z"/>
                        </svg>
                        خرید و ثبت سفارش
                    </button>
                </div>
            </div>
        </div>

        <div class="w-full max-w-sm bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
            <a href="#">
                <img class="p-8 rounded-t-lg" src="{{Vite::asset('resources/images/p4.png')}}" alt="product image" />
            </a>
            <div class="px-5 pb-5">
                <a href="#">
                    <h5 class="text-xl font-semibold tracking-tight text-gray-900 dark:text-white text-center mb-4"> کپسول شماره 4 </h5>
                </a>
                <div class="flex items-center justify-center">
                    <button type="button" class="text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center me-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                        <svg class="w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 21">
                            <path d="M15 12a1 1 0 0 0 .962-.726l2-7A1 1 0 0 0 17 3H3.77L3.175.745A1 1 0 0 0 2.208 0H1a1 1 0 0 0 0 2h.438l.6 2.255v.019l2 7 .746 2.986A3 3 0 1 0 9 17a2.966 2.966 0 0 0-.184-1h2.368c-.118.32-.18.659-.184 1a3 3 0 1 0 3-3H6.78l-.5-2H15Z"/>
                        </svg>
                        خرید و ثبت سفارش
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>


<hr class="w-48 h-1 mx-auto my-4 bg-gray-100 border-0 rounded md:my-10 dark:bg-gray-700">


<div class="container mx-auto p-2">
    <div class="inline-flex items-center justify-center text-3xl text-white mb-4">
        <svg class="w-6 h-6 text-gray-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 21 21">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6.072 10.072 2 2 6-4m3.586 4.314.9-.9a2 2 0 0 0 0-2.828l-.9-.9a2 2 0 0 1-.586-1.414V5.072a2 2 0 0 0-2-2H13.8a2 2 0 0 1-1.414-.586l-.9-.9a2 2 0 0 0-2.828 0l-.9.9a2 2 0 0 1-1.414.586H5.072a2 2 0 0 0-2 2v1.272a2 2 0 0 1-.586 1.414l-.9.9a2 2 0 0 0 0 2.828l.9.9a2 2 0 0 1 .586 1.414v1.272a2 2 0 0 0 2 2h1.272a2 2 0 0 1 1.414.586l.9.9a2 2 0 0 0 2.828 0l.9-.9a2 2 0 0 1 1.414-.586h1.272a2 2 0 0 0 2-2V13.8a2 2 0 0 1 .586-1.414Z"/>
        </svg>
        گواهینامه ها و استاندارد ها
    </div>

    <div class="grid grid-cols-2 md:grid-cols-7 gap-4 place-items-center">
        <div class="text-center bg-white text-gray-800 rounded-lg font-semibold p-2 hover:bg-gray-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/9001.png')}}" alt="">
            <span> ISO 9001 </span>
        </div>
        <div class="text-center bg-white text-gray-800 rounded-lg font-semibold p-2 hover:bg-gray-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/13485.png')}}" alt="">
            <span> ISO 13485 </span>
        </div>
        <div class="text-center bg-white text-gray-800 rounded-lg font-semibold p-2 hover:bg-gray-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/10002.png')}}" alt="">
            <span> ISO 10002 </span>
        </div>
        <div class="text-center bg-white text-gray-800 rounded-lg font-semibold p-2 hover:bg-gray-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/10004.png')}}" alt="">
            <span> ISO 10004 </span>
        </div>

        <hr class="md:block hidden w-1 h-48 mx-auto mx-4 bg-gray-100 border-0 rounded md:mx-10 dark:bg-gray-700">
        <hr class="md:hidden block col-span-2 w-48 h-1 mx-auto my-4 bg-gray-100 border-0 rounded md:my-10 dark:bg-gray-700">

        <div class="text-center bg-white text-gray-800 rounded-lg font-semibold p-2 hover:bg-gray-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/firelogo.png')}}" alt="">
            <span> سازمان آتش نشانی </span>
        </div>
        <div class="text-center bg-white text-gray-800 rounded-lg font-semibold p-2 hover:bg-gray-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/standard.png')}}" alt="">
            <span> سازمان استاندارد  </span>
        </div>
    </div>

</div>


<hr class="w-48 h-1 mx-auto my-4 bg-gray-100 border-0 rounded md:my-10 dark:bg-gray-700">



<div class="container mx-auto p-2">
    <div class="inline-flex items-center justify-center text-3xl text-white mb-8">
        <svg class="w-6 h-6 text-gray-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 18">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13v-3a9 9 0 1 0-18 0v3m2-3h3v7H3a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2Zm11 0h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-3v-7Z"/>
        </svg>
        راه های ارتباطی
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-2 text-white">
        <div class="col-span-4">
            <div class="inline-flex mb-4">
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
            <hr class="w-48 h-1 mx-auto my-4 bg-gray-100 border-0 rounded md:my-10 dark:bg-gray-700">
            شبکه های اجتماعی ما

            <br>
            <br>

            <a href="#telegram" target="_blank" class="inline-flex mb-4">
                <svg class="rotate-45 w-4 h-4 ml-2 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                    <path d="m17.914 18.594-8-18a1 1 0 0 0-1.828 0l-8 18a1 1 0 0 0 1.157 1.376L8 18.281V9a1 1 0 0 1 2 0v9.281l6.758 1.689a1 1 0 0 0 1.156-1.376Z"/>
                </svg>
                @Ashkaratash
            </a>
            <br>
            <a href="#rubika" target="_blank" class="inline-flex mb-4">
                <img src="{{Vite::asset('resources/images/rubika-icon.png')}}" class="w-6" alt="">
                @Ashkaratash
            </a>
            <br>
            <a href="#whatsapp" target="_blank" class="inline-flex mb-4">
                <img src="{{Vite::asset('resources/images/whatsapp-icon.png')}}" class="w-6" alt="">
                @Ashkaratash
            </a>
        </div>
        <hr class="md:block hidden w-1 h-5/6 mx-auto my-2 bg-gray-100 border-0 rounded md:my-5 dark:bg-gray-700">
        <a class="col-span-7" href="https://www.google.com/maps/place/%D8%B4%D8%B1%DA%A9%D8%AA+%D8%A2%D8%B4%DA%A9%D8%A7%D8%B1+%DA%A9%D9%86%D9%86%D8%AF%D9%87+%D8%A2%D8%AA%D8%B4+%D8%A7%DB%8C%D8%B1%D8%A7%D9%86%DB%8C%D8%A7%D9%86+%D9%86%D8%B5%D8%A8+%D9%88+%D8%AA%D8%A7%D9%85%DB%8C%D9%86+%D8%AA%D8%AC%D9%87%DB%8C%D8%B2%D8%A7%D8%AA+%D8%A7%D8%B9%D9%84%D8%A7%D9%85+%D9%88+%D8%A7%D8%B7%D9%81%D8%A7%D8%A1+%D8%AD%D8%B1%DB%8C%D9%82%E2%80%AD/@35.7152459,51.4958816,16z/data=!4m14!1m7!3m6!1s0x3f8e1d2e479cbd7f:0xdb9cec0ee7f6943c!2z2LTYsdqp2Kog2KLYtNqp2KfYsSDaqdmG2YbYr9mHINii2KrYtCDYp9uM2LHYp9mG24zYp9mGINmG2LXYqCDZiCDYqtin2YXbjNmGINiq2KzZh9uM2LLYp9iqINin2LnZhNin2YUg2Ygg2KfYt9mB2KfYoSDYrdix24zZgg!8m2!3d35.7160594!4d51.4957656!16s%2Fg%2F11k9jq_qyw!3m5!1s0x3f8e1d2e479cbd7f:0xdb9cec0ee7f6943c!8m2!3d35.7160594!4d51.4957656!16s%2Fg%2F11k9jq_qyw?entry=ttu" target="_blank">
            <img src="{{Vite::asset('resources/images/map.jpg')}}" class="w-full rounded-lg" alt="">
        </a>
    </div>

</div>

@endsection

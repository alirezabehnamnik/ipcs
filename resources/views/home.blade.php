@extends('layouts.app')

@section('content')

<div class="container mx-auto mt-28 mb-24 md:mb-44 md:shadow-lg">
    <div class="hidden md:block">
        <div class="grid grid-flow-row-dense grid-cols-1 md:grid-cols-4">
            <div class="text-white p-4 bg-neutral-700 rounded-r-lg relative" id="rightPanel">
                <div class="relative py-32 px-8 text-center">
                    <div class="text-2xl text-bold bg-neutral-800 text-center p-2 rounded-full shadow-lg" id="title"></div>
                    <div class="mt-14" id="details"></div>
                    <a href="" target="_blank" id="link" class="shadow-md transition ease-in-out delay-150 hover:-translate-y-1 hover:scale-110 duration-300 mt-14 px-5 py-2.5 text-sm font-medium text-center inline-flex items-center text-white bg-red-700 rounded-full hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">
                        <svg class="w-4 h-4 ml-2 text-neutral-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M5 7.8C6.7 6.3 9.2 5 12 5s5.3 1.3 7 2.8a12.7 12.7 0 0 1 2.7 3.2c.2.2.3.6.3 1s-.1.8-.3 1a2 2 0 0 1-.6 1 12.7 12.7 0 0 1-9.1 5c-2.8 0-5.3-1.3-7-2.8A12.7 12.7 0 0 1 2.3 13c-.2-.2-.3-.6-.3-1s.1-.8.3-1c.1-.4.3-.7.6-1 .5-.7 1.2-1.5 2.1-2.2Zm7 7.2a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                        </svg>
                        مشاهده
                    </a>
                </div>
            </div>
            <div class="col-span-3 bg-neutral-800 rounded-l-lg">
                <div class="card-carousel" id="debug_id_2">
                    <button class="button-spin clockwise z-20">
                        <svg class="w-6 h-6 text-neutral-500 hover:text-white transition ease-in-out delay-150" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 8 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 13 5.7-5.326a.909.909 0 0 0 0-1.348L1 1" />
                        </svg>
                    </button>
                    <div class="inner-carousel">
                        <div>
                            <h4 style="display:none; text-align: center;">نام کپسول 1</h4>
                            <div>
                                <img src="https://astra.ashkaratash.ir/wp-content/uploads/2023/12/01-1.png" class="w-6/12 md:w-full m-auto" alt="">
                            </div>
                            <p style="display: none;"> لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه
                            و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز </p>
                            <a class="hidden" href="https://google.com"></a>
                        </div>
                        <div>
                            <h4 style="display:none; text-align: center;">نام کپسول 2</h4>
                            <div>
                                <img src="https://astra.ashkaratash.ir/wp-content/uploads/2023/12/003.png" class="w-6/12 md:w-full m-auto" alt="">
                            </div>
                            <p style="display: none;"> لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه
                            و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز 2</p>
                            <a class="hidden" href="https://google2.com"></a>
                        </div>
                        <div>
                            <h4 style="display:none; text-align: center;">نام کپسول 3</h4>
                            <div>
                                <img src="https://astra.ashkaratash.ir/wp-content/uploads/2023/12/004.png" class="w-6/12 md:w-full m-auto" alt="">
                            </div>
                            <p style="display: none;"> لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه
                            و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز 3</p>
                            <a class="hidden" href="https://google3.com"></a>
                        </div>
                    </div>
                    <button class="button-spin counterclockwise z-20">
                        <svg class="w-6 h-6 text-neutral-500 hover:text-white transition ease-in-out delay-150" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 8 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 1 1.3 6.326a.91.91 0 0 0 0 1.348L7 13" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card-carousel block md:hidden" id="debug_id_3">
        <button class="button-spin clockwise z-20">
            <svg class="w-6 h-6 text-neutral-500 hover:text-white transition ease-in-out delay-150" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 8 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 13 5.7-5.326a.909.909 0 0 0 0-1.348L1 1" />
            </svg>
        </button>
        <div class="inner-carousel p-2">
            <div class="text-center">
                <h4 class="text-base bg-neutral-800 text-center rounded-full shadow-lg"> نام کپسول 1 </h4>
                <div>
                    <img src="https://astra.ashkaratash.ir/wp-content/uploads/2023/12/01-1.png" class="w-6/12 md:w-full m-auto" alt="">
                </div>
                <p style="font-size: 0.6rem"> لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه
                و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز </p>
                <a style="font-size: 0.6rem;" href="#1" target="_blank" id="link" class="shadow-md px-2.5 py-1 mt-4 font-base text-center inline-flex items-center text-white bg-red-700 rounded-full hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">
                    <svg class="w-3 h-3 ml-2 text-neutral-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M5 7.8C6.7 6.3 9.2 5 12 5s5.3 1.3 7 2.8a12.7 12.7 0 0 1 2.7 3.2c.2.2.3.6.3 1s-.1.8-.3 1a2 2 0 0 1-.6 1 12.7 12.7 0 0 1-9.1 5c-2.8 0-5.3-1.3-7-2.8A12.7 12.7 0 0 1 2.3 13c-.2-.2-.3-.6-.3-1s.1-.8.3-1c.1-.4.3-.7.6-1 .5-.7 1.2-1.5 2.1-2.2Zm7 7.2a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                    </svg>
                    مشاهده
                </a>
            </div>
            <div class="text-center">
                <h4 class="text-base bg-neutral-800 text-center rounded-full shadow-lg"> نام کپسول 2 </h4>
                <div>
                    <img src="https://astra.ashkaratash.ir/wp-content/uploads/2023/12/003.png" class="w-6/12 md:w-full m-auto" alt="">
                </div>
                <p style="font-size: 0.6rem"> لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه
                و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز 2</p>
                <a style="font-size: 0.6rem;" href="#1" target="_blank" id="link" class="shadow-md px-2.5 py-1 mt-4 font-base text-center inline-flex items-center text-white bg-red-700 rounded-full hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">
                    <svg class="w-3 h-3 ml-2 text-neutral-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M5 7.8C6.7 6.3 9.2 5 12 5s5.3 1.3 7 2.8a12.7 12.7 0 0 1 2.7 3.2c.2.2.3.6.3 1s-.1.8-.3 1a2 2 0 0 1-.6 1 12.7 12.7 0 0 1-9.1 5c-2.8 0-5.3-1.3-7-2.8A12.7 12.7 0 0 1 2.3 13c-.2-.2-.3-.6-.3-1s.1-.8.3-1c.1-.4.3-.7.6-1 .5-.7 1.2-1.5 2.1-2.2Zm7 7.2a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                    </svg>
                    مشاهده
                </a>
            </div>
            <div class="text-center">
                <h4 class="text-base bg-neutral-800 text-center rounded-full shadow-lg"> نام کپسول 3 </h4>
                <div>
                    <img src="https://astra.ashkaratash.ir/wp-content/uploads/2023/12/004.png" class="w-6/12 md:w-full m-auto" alt="">
                </div>
                <p style="font-size: 0.6rem"> لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ و با استفاده از طراحان گرافیک است چاپگرها و متون بلکه روزنامه
                و مجله در ستون و سطرآنچنان که لازم است و برای شرایط فعلی تکنولوژی مورد نیاز 3</p>
                <a style="font-size: 0.6rem;" href="#3" target="_blank" id="link" class="shadow-md px-2.5 py-1 mt-4 font-base text-center inline-flex items-center text-white bg-red-700 rounded-full hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">
                    <svg class="w-3 h-3 ml-2 text-neutral-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd" d="M5 7.8C6.7 6.3 9.2 5 12 5s5.3 1.3 7 2.8a12.7 12.7 0 0 1 2.7 3.2c.2.2.3.6.3 1s-.1.8-.3 1a2 2 0 0 1-.6 1 12.7 12.7 0 0 1-9.1 5c-2.8 0-5.3-1.3-7-2.8A12.7 12.7 0 0 1 2.3 13c-.2-.2-.3-.6-.3-1s.1-.8.3-1c.1-.4.3-.7.6-1 .5-.7 1.2-1.5 2.1-2.2Zm7 7.2a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd"/>
                    </svg>
                    مشاهده
                </a>
            </div>
        </div>
        <button class="button-spin counterclockwise z-20">
            <svg class="w-6 h-6 text-neutral-500 hover:text-white transition ease-in-out delay-150" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 8 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 1 1.3 6.326a.91.91 0 0 0 0 1.348L7 13" />
            </svg>
        </button>
    </div>

</div>


<div class="container-fluid mx-auto p-14 md:mt-48 mt-0 bg-neutral-800">
    <div class="container mx-auto">
        <div class="inline-flex items-center justify-center text-white mb-4 pb-10 title-design">
            <svg class="w-6 h-6 text-neutral-800 dark:text-white ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
            </svg>
            <div>
                <span class="text-2xl text-red-300 font-medium pl-12">
                    دسته بندی
                </span>
                <br>
                محصولات
            </div>
        </div>
        <div class="md:mx-24 mx-16 grid md:grid-cols-8 grid-cols-1 gap-4">
            <div></div>
            <div></div>
            <a href="#" class="product-cat">
                <img src="{{Vite::asset('resources/images/p1.png')}}" width="126" alt="">
                <div class="bg-neutral-900/30 p-1"> کپسول کوچک </div>
            </a>
            <a href="#" class="product-cat">
                <img src="{{Vite::asset('resources/images/p2.png')}}" width="126" alt="">
                <div class="bg-neutral-900/30 p-1"> کپسول متوسط </div>
            </a>
            <a href="#" class="product-cat">
                <img src="{{Vite::asset('resources/images/p3.png')}}" width="126" alt="">
                <div class="bg-neutral-900/30 p-1"> کپسول بزرگ </div>
            </a>
            <a href="#" class="product-cat">
                <img src="{{Vite::asset('resources/images/p4.png')}}" width="126" alt="">
                <div class="bg-neutral-900/30 p-1"> کپسول Co2 </div>
            </a>
        </div>
    </div>
</div>

<div class="main relative h-screen spacer-image">
    <div class="spacer absolute"></div>
    <div class="relative content-center z-10 md:py-48 py-24">
        <div class="md:p-10 p-2 bg-neutral-600/70 rounded-3xl shadow-lg absolute md:mx-24 mx-2 w-12/12">
            <div class="relative">
                <div class="text-2xl mb-10 title-design"> آشکارکننده آتش ایرانیان </div>
                <img src="{{Vite::asset('resources/images/aka-logo.png')}}" class="md:absolute m-auto left-0 top-0" width="256" class="m-auto" lt="">
                <p class="md:text-center text-right leading-9">
                    شرکت مهندسی آشکارکننده آتش ایرانیان (آکا انرژی) ، یک شرکت نوین و توسعه یافته در عرصه مشاوره، طراحی، نظارت، اجرا و
                    تامین
                    تجهیزات آتش نشانی مورد تایید سازمان آتش نشانی میباشد که با کمک متخصصین توانا و به همراه مدیری مسئولیت پذیر توانسته
                    است
                    در مدت زمانی کوتاه خود را به عنوان یکی از عناصر اصلی صنعت آتش نشانی تبدیل کند.
                    <br>
                    آکا انرژی نماینده انحصاری کپسول های خاموش
                    کننده هونامیک اعم از پودری (BC,ABC,CO2) و سیستم های اعلام حریق آدرس پذیر برند 507 که مورد تایید سازمان آتشنشانی می
                    باشند.
                    <br>
                    شعار این مجموعه همواره سرعت ، دقت و کسب رضایت مشتری در ارائه خدمات و ارسال تجهیزات بوده و خواهد بود.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid mx-auto md:p-32 p-14 bg-neutral-800">
    <div class="container mx-auto">
        <div class="inline-flex items-center justify-center text-white mb-4 title-design">
            <svg class="w-6 h-6 text-neutral-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 21 20">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m11.479 1.712 2.367 4.8a.532.532 0 0 0 .4.292l5.294.769a.534.534 0 0 1 .3.91l-3.83 3.735a.534.534 0 0 0-.154.473l.9 5.272a.535.535 0 0 1-.775.563l-4.734-2.49a.536.536 0 0 0-.5 0l-4.73 2.487a.534.534 0 0 1-.775-.563l.9-5.272a.534.534 0 0 0-.154-.473L2.158 8.48a.534.534 0 0 1 .3-.911l5.294-.77a.532.532 0 0 0 .4-.292l2.367-4.8a.534.534 0 0 1 .96.004Z"/>
            </svg>
            <div>
                <span class="text-2xl text-red-300 font-medium pl-12">
                    برترین
                </span>
                <br>
                محصولات
            </div>
        </div>

        <div class="items-slider owl-carousel owl-theme mt-10">
            <div class="item pb-10">
                <div class="crproduct bg-neutral-900/70 border-1 border-neutral-200 relative shadow-lg p-4">
                    {{-- <img class="rounded-b-3xl" src="{{Vite::asset('resources/images/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;right: 0;z-index:1;" alt=""> --}}
                    <div class="image w-64 relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/p1.png')}}" alt="p1">
                    </div>
                    <div class="details pt-6 pb-4 px-2">
                        <span>
                            کپسول Co2 بزرگ مدل B896
                        </span>
                    </div>
                    <div class="show relative">
                        <div class="absolute w-full items-center flex justify-between">
                            <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                مشاهده محصول
                            </a>
                            <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                B896
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item pb-10">
                <div class="crproduct bg-neutral-900/70 border-1 border-neutral-200 relative shadow-lg p-4">
                    {{-- <img class="rounded-b-3xl" src="{{Vite::asset('resources/images/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;right: 0;z-index:1;" alt=""> --}}
                    <div class="image w-64 relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/p2.png')}}" alt="p1">
                    </div>
                    <div class="details pt-6 pb-4 px-2">
                        <span>
                            کپسول Co2 بزرگ مدل B896
                        </span>
                    </div>
                    <div class="show relative">
                        <div class="absolute w-full items-center flex justify-between">
                            <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                مشاهده محصول
                            </a>
                            <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                B896
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item pb-10">
                <div class="crproduct bg-neutral-900/70 border-1 border-neutral-200 relative shadow-lg p-4">
                    {{-- <img class="rounded-b-3xl" src="{{Vite::asset('resources/images/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;right: 0;z-index:1;" alt=""> --}}
                    <div class="image w-64 relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/p3.png')}}" alt="p1">
                    </div>
                    <div class="details pt-6 pb-4 px-2">
                        <span>
                            کپسول Co2 بزرگ مدل B896
                        </span>
                    </div>
                    <div class="show relative">
                        <div class="absolute w-full items-center flex justify-between">
                            <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                مشاهده محصول
                            </a>
                            <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                B896
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item pb-10">
                <div class="crproduct bg-neutral-900/70 border-1 border-neutral-200 relative shadow-lg p-4">
                    {{-- <img class="rounded-b-3xl" src="{{Vite::asset('resources/images/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;right: 0;z-index:1;" alt=""> --}}
                    <div class="image w-64 relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/p4.png')}}" alt="p1">
                    </div>
                    <div class="details pt-6 pb-4 px-2">
                        <span>
                            کپسول Co2 بزرگ مدل B896
                        </span>
                    </div>
                    <div class="show relative">
                        <div class="absolute w-full items-center flex justify-between">
                            <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                مشاهده محصول
                            </a>
                            <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                B896
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item pb-10">
                <div class="crproduct bg-neutral-900/70 border-1 border-neutral-200 relative shadow-lg p-4">
                    {{-- <img class="rounded-b-3xl" src="{{Vite::asset('resources/images/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;right: 0;z-index:1;" alt=""> --}}
                    <div class="image w-64 relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/p1.png')}}" alt="p1">
                    </div>
                    <div class="details pt-6 pb-4 px-2">
                        <span>
                            کپسول Co2 بزرگ مدل B896
                        </span>
                    </div>
                    <div class="show relative">
                        <div class="absolute w-full items-center flex justify-between">
                            <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                مشاهده محصول
                            </a>
                            <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                B896
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item pb-10">
                <div class="crproduct bg-neutral-900/70 border-1 border-neutral-200 relative shadow-lg p-4">
                    {{-- <img class="rounded-b-3xl" src="{{Vite::asset('resources/images/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;right: 0;z-index:1;" alt=""> --}}
                    <div class="image w-64 relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/p1.png')}}" alt="p1">
                    </div>
                    <div class="details pt-6 pb-4 px-2">
                        <span>
                            کپسول Co2 بزرگ مدل B896
                        </span>
                    </div>
                    <div class="show relative">
                        <div class="absolute w-full items-center flex justify-between">
                            <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                مشاهده محصول
                            </a>
                            <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                B896
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item pb-10">
                <div class="crproduct bg-neutral-900/70 border-1 border-neutral-200 relative shadow-lg p-4">
                    {{-- <img class="rounded-b-3xl" src="{{Vite::asset('resources/images/wave.png')}}" width="100%" style="transform: rotate(180deg);position:absolute;top: 0;right: 0;z-index:1;" alt=""> --}}
                    <div class="image w-64 relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/p1.png')}}" alt="p1">
                    </div>
                    <div class="details pt-6 pb-4 px-2">
                        <span>
                            کپسول Co2 بزرگ مدل B896
                        </span>
                    </div>
                    <div class="show relative">
                        <div class="absolute w-full items-center flex justify-between">
                            <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                مشاهده محصول
                            </a>
                            <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                B896
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="container-fluid mx-auto p-14 ">
    <div class="container mx-auto">
        <div class="inline-flex items-center justify-center text-white mb-4 pb-10 title-design">
            <svg class="w-7 h-7 ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
            </svg>

            <div>
                <span class="text-2xl text-red-300 font-medium pl-12">
                    نمایشگاه ها
                </span>
                <br>
                و گالری
            </div>
        </div>

        <div class="gallery-slider owl-carousel owl-theme mt-10">
            <div class="item">
                <div class="gallery relative shadow-lg rounded-lg cursor-pointer">
                    <div class="image relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/gallery/1.jpg')}}" class="rounded-lg" alt="p1">
                        <div class="show absolute bottom-0 w-full rounded-lg bg-neutral-800/80 overflow-hidden">
                            <div class="p-2"> نمایشگاه بین المللی </div>
                            <div class="absolute w-full items-center flex justify-between right-0 p-2 pt-4">
                                <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    تهران
                                </span>
                                <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                    مشاهده گالری
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="gallery relative shadow-lg rounded-lg cursor-pointer">
                    <div class="image relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/gallery/2.jpg')}}" class="rounded-lg" alt="p1">
                        <div class="show absolute bottom-0 w-full rounded-lg bg-neutral-800/80 overflow-hidden">
                            <div class="p-2"> نمایشگاه بین المللی </div>
                            <div class="absolute w-full items-center flex justify-between right-0 p-2 pt-4">
                                <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    گیلان
                                </span>
                                <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                    مشاهده گالری
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="gallery relative shadow-lg rounded-lg cursor-pointer">
                    <div class="image relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/gallery/3.jpg')}}" class="rounded-lg" alt="p1">
                        <div class="show absolute bottom-0 w-full rounded-lg bg-neutral-800/80 overflow-hidden">
                            <div class="p-2"> نمایشگاه بین المللی </div>
                            <div class="absolute w-full items-center flex justify-between right-0 p-2 pt-4">
                                <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    شیراز
                                </span>
                                <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                    مشاهده گالری
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="gallery relative shadow-lg rounded-lg cursor-pointer">
                    <div class="image relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/gallery/1.jpg')}}" class="rounded-lg" alt="p1">
                        <div class="show absolute bottom-0 w-full rounded-lg bg-neutral-800/80 overflow-hidden">
                            <div class="p-2"> نمایشگاه بین المللی </div>
                            <div class="absolute w-full items-center flex justify-between right-0 p-2 pt-4">
                                <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    تهران
                                </span>
                                <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                    مشاهده گالری
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="gallery relative shadow-lg rounded-lg cursor-pointer">
                    <div class="image relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/gallery/1.jpg')}}" class="rounded-lg" alt="p1">
                        <div class="show absolute bottom-0 w-full rounded-lg bg-neutral-800/80 overflow-hidden">
                            <div class="p-2"> نمایشگاه بین المللی </div>
                            <div class="absolute w-full items-center flex justify-between right-0 p-2 pt-4">
                                <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    تهران
                                </span>
                                <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                    مشاهده گالری
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="gallery relative shadow-lg rounded-lg cursor-pointer">
                    <div class="image relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/gallery/1.jpg')}}" class="rounded-lg" alt="p1">
                        <div class="show absolute bottom-0 w-full rounded-lg bg-neutral-800/80 overflow-hidden">
                            <div class="p-2"> نمایشگاه بین المللی </div>
                            <div class="absolute w-full items-center flex justify-between right-0 p-2 pt-4">
                                <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    تهران
                                </span>
                                <a href="#" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                    مشاهده گالری
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{--

<div class="container mx-auto p-2 my-48">
    <div class="inline-flex items-center justify-center text-3xl text-white mb-4">
        <svg class="w-6 h-6 text-neutral-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 21 21">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6.072 10.072 2 2 6-4m3.586 4.314.9-.9a2 2 0 0 0 0-2.828l-.9-.9a2 2 0 0 1-.586-1.414V5.072a2 2 0 0 0-2-2H13.8a2 2 0 0 1-1.414-.586l-.9-.9a2 2 0 0 0-2.828 0l-.9.9a2 2 0 0 1-1.414.586H5.072a2 2 0 0 0-2 2v1.272a2 2 0 0 1-.586 1.414l-.9.9a2 2 0 0 0 0 2.828l.9.9a2 2 0 0 1 .586 1.414v1.272a2 2 0 0 0 2 2h1.272a2 2 0 0 1 1.414.586l.9.9a2 2 0 0 0 2.828 0l.9-.9a2 2 0 0 1 1.414-.586h1.272a2 2 0 0 0 2-2V13.8a2 2 0 0 1 .586-1.414Z"/>
        </svg>
        گواهینامه ها و استاندارد ها
    </div>

    <div class="grid grid-cols-2 md:grid-cols-7 gap-4 place-items-center">
        <div class="text-center bg-white text-neutral-800 rounded-lg font-semibold p-2 hover:bg-neutral-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/9001.png')}}" alt="">
            <span> ISO 9001 </span>
        </div>
        <div class="text-center bg-white text-neutral-800 rounded-lg font-semibold p-2 hover:bg-neutral-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/13485.png')}}" alt="">
            <span> ISO 13485 </span>
        </div>
        <div class="text-center bg-white text-neutral-800 rounded-lg font-semibold p-2 hover:bg-neutral-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/10002.png')}}" alt="">
            <span> ISO 10002 </span>
        </div>
        <div class="text-center bg-white text-neutral-800 rounded-lg font-semibold p-2 hover:bg-neutral-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/10004.png')}}" alt="">
            <span> ISO 10004 </span>
        </div>

        <hr class="md:block hidden w-1 h-48 mx-auto mx-4 bg-neutral-100 border-0 rounded md:mx-10 dark:bg-neutral-700">
        <hr class="md:hidden block col-span-2 w-48 h-1 mx-auto my-4 bg-neutral-100 border-0 rounded md:my-10 dark:bg-neutral-700">

        <div class="text-center bg-white text-neutral-800 rounded-lg font-semibold p-2 hover:bg-neutral-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/firelogo.png')}}" alt="">
            <span> سازمان آتش نشانی </span>
        </div>
        <div class="text-center bg-white text-neutral-800 rounded-lg font-semibold p-2 hover:bg-neutral-300">
            <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/standard.png')}}" alt="">
            <span> سازمان استاندارد  </span>
        </div>
    </div>

</div>
 --}}




<div class="container-fluid mx-auto p-14 md:mt-48 mt-12 bg-neutral-700/60">
    <div class="container mx-auto">
        <div class="inline-flex items-center justify-center text-white mb-8 title-design">
            <svg class="w-6 h-6 text-neutral-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 18">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 13v-3a9 9 0 1 0-18 0v3m2-3h3v7H3a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2Zm11 0h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-3v-7Z"/>
            </svg>
            <div>
                <span class="text-2xl text-red-300 font-medium pl-12">
                    راه های ارتباط
                </span>
                <br>
                با ما
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-2 text-white">
            <div class="col-span-5">
                <div class="inline-flex">
                    <div>
                        <div class="text-white bg-red-700 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center me-1">
                            <svg class="w-6 h-6 animated-element" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 21">
                                <g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                    <path d="M8 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                    <path d="M13.8 12.938h-.01a7 7 0 1 0-11.465.144h-.016l.141.17c.1.128.2.252.3.372L8 20l5.13-6.248c.193-.209.373-.429.54-.66l.13-.154Z" />
                                </g>
                            </svg>
                        </div>
                    </div>
                    <div class="mr-2 ltr">
                        <div class="text-lg font-bold">
                            تهران - خیابان دماوند - ایستگاه بی آرتی ابوریحان - نبش کوچه تیموری - پلاک 406 - واحد 7
                        </div>
                    </div>
                </div>
                <hr class="w-48 h-1 mx-auto my-4 bg-neutral-100 border-0 rounded md:my-10 dark:bg-neutral-700">
                <div class="grid md:grid-cols-3 grid-cols-1 gap-2 my-8">
                    <div class="inline-flex">
                        <div>
                            <div class="text-white bg-red-700 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center me-1">
                                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m18.4 14.8-1.2-1.3a1.7 1.7 0 0 0-2.4 0l-.7.7a1.7 1.7 0 0 1-2.4 0l-1.9-1.9a1.7 1.7 0 0 1 0-2.4l.7-.6a1.7 1.7 0 0 0 0-2.5L9.2 5.6a1.6 1.6 0 0 0-2.4 0c-3.2 3.2-1.7 6.9 1.5 10 3.2 3.3 7 4.8 10.1 1.6a1.6 1.6 0 0 0 0-2.4Z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mr-2 ltr">
                            <div class="text-sm mb-1">
                                دفتر مرکزی
                            </div>
                            <div class="text-lg font-bold">
                                021-77400417
                            </div>
                        </div>
                    </div>
                    <div class="inline-flex">
                        <div>
                            <div class="text-white bg-red-700 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center me-1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                            </div>
                        </div>
                        <div class="mr-2 ltr">
                            <div class="text-sm mb-1">
                                مدیر داخلی
                            </div>
                            <div class="text-lg font-bold">
                                09120242924
                            </div>
                        </div>
                    </div>
                    <div class="inline-flex">
                        <div>
                            <div class="text-white bg-red-700 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center me-1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
                                </svg>
                            </div>
                        </div>
                        <div class="mr-2 ltr">
                            <div class="text-sm mb-1">
                                مدیر فروش و بازرگانی
                            </div>
                            <div class="text-lg font-bold">
                                09356446125
                            </div>
                        </div>
                    </div>
                    <div class="inline-flex mt-6">
                        <div>
                            <div class="text-white bg-red-700 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center me-1">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>

                            </div>
                        </div>
                        <div class="mr-2 ltr">
                            <div class="text-sm mb-1">
                                ایمیل
                            </div>
                            <div class="text-lg font-bold">
                                Ashkar.atash@yahoo.com
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="w-48 h-1 mx-auto my-4 bg-neutral-100 border-0 rounded md:my-10 dark:bg-neutral-700">
                <div class="grid md:grid-cols-3 grid-cols-1 gap-2 my-8">
                    <div class="inline-flex">
                        <div>
                            <div class="text-white bg-red-700 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center me-1">
                                {{-- <svg class="rotate-45 w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 18 20">
                                    <path d="m17.914 18.594-8-18a1 1 0 0 0-1.828 0l-8 18a1 1 0 0 0 1.157 1.376L8 18.281V9a1 1 0 0 1 2 0v9.281l6.758 1.689a1 1 0 0 0 1.156-1.376Z"/>
                                </svg> --}}
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 -rotate-45">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                </svg>

                            </div>
                        </div>
                        <div class="mr-2 ltr">
                            <div class="text-sm mb-1">
                                تلگرام
                            </div>
                            <a href="#" class="text-lg font-bold">
                                Ashkaratash
                            </a>
                        </div>
                    </div>
                    <div class="inline-flex">
                        <div>
                            <div class="text-white bg-red-700 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center me-1">
                                <img src="{{Vite::asset('resources/images/rubika-icon.png')}}" class="w-6" alt="">
                            </div>
                        </div>
                        <div class="mr-2 ltr">
                            <div class="text-sm mb-1">
                                روبیکا
                            </div>
                            <a href="#" class="text-lg font-bold">
                                Ashkaratash
                            </a>
                        </div>
                    </div>
                    <div class="inline-flex">
                        <div>
                            <div class="text-white bg-red-700 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center me-1">
                                <img src="{{Vite::asset('resources/images/whatsapp-icon.png')}}" class="w-6" alt="">
                            </div>
                        </div>
                        <div class="mr-2 ltr">
                            <div class="text-sm mb-1">
                                واتس اپ
                            </div>
                            <a href="#" class="text-lg font-bold">
                                Ashkaratash
                            </a>
                        </div>
                    </div>
                    <div class="inline-flex mt-6">
                        <div>
                            <div class="text-white bg-red-700 font-medium rounded-full text-sm p-2.5 text-center inline-flex items-center me-1">
                                <img src="{{Vite::asset('resources/images/instagram-icon.png')}}" class="w-6" alt="">
                            </div>
                        </div>
                        <div class="mr-2 ltr">
                            <div class="text-sm mb-1">
                                اینستاگرام
                            </div>
                            <a href="#" class="text-lg font-bold">
                                Aka.energy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-span-7 text-center block overflow-hidden rounded-lg">
                <a href="https://www.google.com/maps/place/%D8%B4%D8%B1%DA%A9%D8%AA+%D8%A2%D8%B4%DA%A9%D8%A7%D8%B1+%DA%A9%D9%86%D9%86%D8%AF%D9%87+%D8%A2%D8%AA%D8%B4+%D8%A7%DB%8C%D8%B1%D8%A7%D9%86%DB%8C%D8%A7%D9%86+%D9%86%D8%B5%D8%A8+%D9%88+%D8%AA%D8%A7%D9%85%DB%8C%D9%86+%D8%AA%D8%AC%D9%87%DB%8C%D8%B2%D8%A7%D8%AA+%D8%A7%D8%B9%D9%84%D8%A7%D9%85+%D9%88+%D8%A7%D8%B7%D9%81%D8%A7%D8%A1+%D8%AD%D8%B1%DB%8C%D9%82%E2%80%AD/@35.7152459,51.4958816,16z/data=!4m14!1m7!3m6!1s0x3f8e1d2e479cbd7f:0xdb9cec0ee7f6943c!2z2LTYsdqp2Kog2KLYtNqp2KfYsSDaqdmG2YbYr9mHINii2KrYtCDYp9uM2LHYp9mG24zYp9mGINmG2LXYqCDZiCDYqtin2YXbjNmGINiq2KzZh9uM2LLYp9iqINin2LnZhNin2YUg2Ygg2KfYt9mB2KfYoSDYrdix24zZgg!8m2!3d35.7160594!4d51.4957656!16s%2Fg%2F11k9jq_qyw!3m5!1s0x3f8e1d2e479cbd7f:0xdb9cec0ee7f6943c!8m2!3d35.7160594!4d51.4957656!16s%2Fg%2F11k9jq_qyw?entry=ttu" target="_blank">
                    <img src="{{Vite::asset('resources/images/map.jpg')}}" class="w-full scale-300 md:scale-100" alt="">
                </a>
            </div>
        </div>
    </div>
</div>
<img src="{{Vite::asset('resources/images/wave2.png')}}" width="100%" style="transform: rotate(180deg);" alt="">

@endsection

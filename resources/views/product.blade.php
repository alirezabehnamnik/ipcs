@extends('layouts.app')

@section('content')

<div class="container mx-auto p-2 md:p-14 md:mt-28 mt-0 bg-neutral-800 rounded-lg">

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-neutral-200 mt-32 md:mt-0">
        <div class="rounded-3xl p-4">
            <div class="w-full inline-flex justify-between">
                <h2 class="text-2xl font-bold">
                    {{$data->name}}
                </h2>
                <span class="text-sm text-neutral-300/60 inline-flex items-center">
                    {{$data->prefix}}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                    </svg>
                </span>
            </div>
            {{-- <hr class="w-48 h-1 mx-auto my-4 bg-neutral-100 border-0 rounded md:my-10 dark:bg-neutral-700"> --}}
            <hr class="h-px mt-4 mb-2 bg-neutral-200 border-0 dark:bg-neutral-700">
            <span class="text-neutral-300/60">
                <div> دسته بندی </div>
                <a href="{{route('showCat', ['prefix' => $data->Category->prefix])}}" class="text-red-500"> {{$data->Category->name}} </a>
            </span>
            <div class="rounded-2xl text-sm bg-neutral-600/60 p-6 mt-8 shadow-lg">
                <span class="text-neutral-300/60 items-center inline-flex w-full mb-4">
                    وضعیت:
                    @if ($data->stock)
                        <span class="mr-2 bg-green-100 text-green-800 text-xs font-medium me-2 px-3.5 py-1 rounded-full dark:bg-green-900 dark:text-green-300"> موجود در انبار </span>
                    @else
                        <span class="mr-2 bg-red-100 text-red-800 text-xs font-medium me-2 px-3.5 py-1 rounded-full dark:bg-red-900 dark:text-red-300"> ناموجود </span>
                    @endif
                </span>

                <span class="font-bold"> برای ثبت سفارش همین حالا با ما تماس بگیرید. </span>

                <div class="w-full mt-6 text-center">
                    <button type="button" class="shadow-lg focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-full text-lg px-6 py-4 text-center inline-flex items-center bg-green-600 hover:bg-green-700 focus:ring-green-800">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 ml-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        ثبت سفارش
                    </button>
                </div>
            </div>
        </div>
        <div class="product-image-zoom w-full md:col-span-2 flex items-center">
            <div class="w-80 m-auto">
                <img src="{{Vite::asset('resources/images/product/'.$data->image)}}" class="" alt="">
            </div>
            <button class="zoom-toggle rounded-full p-2">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-7 h-7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607ZM10.5 7.5v6m3-3h-6" />
                </svg>
            </button>
            <div class="zoom-window"></div>
        </div>
        <div>
            <div class="rounded-2xl text-sm bg-neutral-600/60 p-6">
                <h1 class="font-bold text-md mb-8">
                    ویژگی های محصول
                </h1>
                <div class="mb-4">
                    توضیحات:
                    <span> {{$data->description}} </span>
                </div>
                <div class="leading-10">
                    <div class="bg-neutral-600 px-2 my-2 rounded-full hover:shadow-lg inline-flex justify-between w-full items-center text-neutral-300">
                        ظرفیت اسمی:
                        <span> {{$data->weight}}lit </span>
                    </div>
                    @include('details')
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mx-auto p-2 md:p-14 md:mt-28 mt-0 bg-neutral-800 rounded-lg">
    <div class="inline-flex items-center justify-center text-white mb-4 title-design">
        <svg class="w-6 h-6 text-neutral-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 21 20">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m11.479 1.712 2.367 4.8a.532.532 0 0 0 .4.292l5.294.769a.534.534 0 0 1 .3.91l-3.83 3.735a.534.534 0 0 0-.154.473l.9 5.272a.535.535 0 0 1-.775.563l-4.734-2.49a.536.536 0 0 0-.5 0l-4.73 2.487a.534.534 0 0 1-.775-.563l.9-5.272a.534.534 0 0 0-.154-.473L2.158 8.48a.534.534 0 0 1 .3-.911l5.294-.77a.532.532 0 0 0 .4-.292l2.367-4.8a.534.534 0 0 1 .96.004Z"/>
        </svg>
        <div>
            <span class="text-2xl text-red-300 font-medium pl-12">
                محصولات
            </span>
            <br>
            مشابه
        </div>
    </div>

    <div class="items-slider owl-carousel owl-theme mt-10">
        @foreach ($products as $prod)
            <div class="item pb-10">
                <div class="crproduct bg-neutral-900/70 border-1 border-neutral-200 relative shadow-lg p-4">
                    <div class="absolute top-4 right-4">
                        @if ($prod->stock)
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-3.5 py-1 rounded-full dark:bg-green-900 dark:text-green-300"> موجود در انبار </span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-3.5 py-1 rounded-full dark:bg-red-900 dark:text-red-300"> ناموجود </span>
                        @endif
                    </div>
                    <div class="image w-48 relative z-10 m-auto">
                        <img src="{{Vite::asset('resources/images/product/'.$prod->image)}}" alt="p1">
                    </div>
                    <div class="details pt-6 pb-4 px-2 flex justify-between">
                        <span>
                            {{$prod->name}}
                        </span>
                        <span class="text-sm text-gray-300/60"> {{$prod->weight}} لیتری / <a href="{{route('showCat', ['prefix' => $prod->prefix])}}" class="transition ease-in-out delay-100 text-red-500/60 hover:text-red-500"> {{$prod->Category->name}} </a> </span>
                    </div>
                    <div class="show relative">
                        <div class="absolute w-full items-center flex justify-between">
                            <a href="{{route('showProd', ['id' => $prod->id])}}" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                                مشاهده محصول
                            </a>
                            <span class="text-sm text-neutral-300/60 inline-flex items-center">
                                {{$prod->prefix}}
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection

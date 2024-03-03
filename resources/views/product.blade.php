@extends('layouts.app')

@section('content')

<div class="container mx-auto p-14 md:mt-28 mt-0 bg-neutral-800 rounded-lg">

    {{-- <div class="bg-neutral-900/70 rounded-full py-2 px-6 inline-flex w-full mb-8">
        <a href="/" class="inline-flex">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 ml-2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
            </svg>
            صفحه اصلی
        </a>
        <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
        </svg>
        محصولات
        <svg class="w-5 h-5 text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
        </svg>
        <span class="text-red-500"> {{$data->name}} </span>
    </div> --}}


    <div class="grid grid-cols-4 gap-4 text-neutral-200">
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
                <a href="#" class="text-red-500"> {{$data->Category->name}} </a>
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
        <div class="w-full col-span-2 flex items-center">
            <img src="{{Vite::asset('resources/images/product/'.$data->image)}}" class="h-96 m-auto" alt="">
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

@endsection

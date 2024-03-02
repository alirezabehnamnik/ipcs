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


    <div class="mb-24">
        <div class="bg-neutral-500/30 shadow-lg rounded-lg w-2/5 m-auto p-2 flex justify-between items-center">
            <div class="w-full">
                <h2 class="text-xl font-bold">
                    {{$data->name}}
                </h2>
                <span class="text-neutral-300/60 items-center inline-flex">
                    @if ($data->stock)
                        <span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-3.5 py-1 rounded-full dark:bg-green-900 dark:text-green-300"> موجود در انبار </span>
                    @else
                        <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-3.5 py-1 rounded-full dark:bg-red-900 dark:text-red-300"> ناموجود </span>
                    @endif
                </span>
            </div>
            <img src="{{Vite::asset('resources/images/product/'.$data->image)}}" class="h-96 m-auto" alt="">
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div class="rounded-3xl p-4 leading-10 shadow-lg">
            <h1 class="mt-8 text-lg text-center font-bold">
                ویژگی های محصول
            </h1>
            <hr class="w-48 h-1 mx-auto my-4 bg-neutral-100 border-0 rounded md:my-10 dark:bg-neutral-700">
            <div class="mr-2">
                <div>
                    برند:
                    <a href="#" class="text-red-400"> {{$data->Brand->name}} </a>
                </div>
                <div>
                    کد محصول:
                    <span> {{$data->prefix}} </span>
                </div>
                <div>
                    وزن:
                    <span> {{$data->weight}} کیلویی </span>
                </div>
                <div>
                    توضیحات:
                    <br>
                    <span> {{$data->description}} </span>
                </div>
            </div>
        </div>
        <div class="rounded-3xl p-4 leading-10 shadow-lg">
            <h1 class="mt-8 text-lg text-center font-bold">
                ویژگی های محصول
            </h1>
            <hr class="w-48 h-1 mx-auto my-4 bg-neutral-100 border-0 rounded md:my-10 dark:bg-neutral-700">
            <div class="mr-2">
                <div>
                    برند:
                    <a href="#" class="text-red-400"> {{$data->Brand->name}} </a>
                </div>
                <div>
                    کد محصول:
                    <span> {{$data->prefix}} </span>
                </div>
                <div>
                    وزن:
                    <span> {{$data->weight}} کیلویی </span>
                </div>
                <div>
                    توضیحات:
                    <br>
                    <span> {{$data->description}} </span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

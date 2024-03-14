@extends('layouts.app')

@section('content')

<div class="container mx-auto p-2 md:p-14 md:mt-28 mt-0 bg-neutral-800 rounded-lg">
    <div class="mb-4 md:mt-0 mt-24">
        <form class="w-full mx-auto" method="get" action="{{route('shop')}}">
            <label for="default-search" class="mb-2 text-sm font-medium text-neutral-900 sr-only dark:text-white">Search</label>
            <div class="relative">
                @if (!$query)
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-neutral-500 dark:text-neutral-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                @endif
                <input type="search" id="default-search" name="query" class="block w-full p-4 ps-10 text-sm text-neutral-900 border border-neutral-300 rounded-lg bg-neutral-50 focus:ring-red-500 focus:border-red-500 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-red-500 dark:focus:border-red-500" placeholder="نام, کد, دسته بندی, توضیحات محصول..." value="{{ $query ?? '' }}" />
                <button type="submit" class="text-white absolute end-2.5 bottom-2.5 bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800"> جستجو </button>
                @if ($query)
                    <a href="{{route('shop')}}" class="text-red-400 absolute end-14 bottom-2.5 px-2 py-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </a>
                @endif
            </div>
        </form>
    </div>
    <div class="main grid grid-cols-1 md:grid-cols-4 gap-4">
        @foreach ($products as $prod)
            <div>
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

@extends('layouts.app')

@section('content')

<div class="container mx-auto p-2 md:p-14 md:mt-28 mt-0 bg-neutral-800 rounded-lg">
    <div class="inline-flex items-center justify-center text-white mb-4 title-design md:mt-0 mt-24">
        <svg class="w-6 h-6 text-neutral-800 dark:text-white ml-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 21 20">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m11.479 1.712 2.367 4.8a.532.532 0 0 0 .4.292l5.294.769a.534.534 0 0 1 .3.91l-3.83 3.735a.534.534 0 0 0-.154.473l.9 5.272a.535.535 0 0 1-.775.563l-4.734-2.49a.536.536 0 0 0-.5 0l-4.73 2.487a.534.534 0 0 1-.775-.563l.9-5.272a.534.534 0 0 0-.154-.473L2.158 8.48a.534.534 0 0 1 .3-.911l5.294-.77a.532.532 0 0 0 .4-.292l2.367-4.8a.534.534 0 0 1 .96.004Z"/>
        </svg>
        <div>
            <span class="text-2xl text-red-300 font-medium pl-12">
                دسته بندی
            </span>
            <br>
            {{$category->name}}
        </div>
    </div>
    <div class="grid md:grid-cols-4 grid-cols-1 gap-4">
        @foreach ($data as $v)
            <div class="crproduct bg-neutral-900/70 border-1 border-neutral-200 relative shadow-lg p-4">
                <div class="absolute top-4 right-4">
                    @if ($v->stock)
                        <span class="bg-green-100 text-green-800 text-xs font-medium px-3.5 py-1 rounded-full dark:bg-green-900 dark:text-green-300"> موجود در انبار </span>
                    @else
                        <span class="bg-red-100 text-red-800 text-xs font-medium px-3.5 py-1 rounded-full dark:bg-red-900 dark:text-red-300"> ناموجود </span>
                    @endif
                </div>
                <div class="image w-48 relative z-10 m-auto">
                    <img src="{{Vite::asset('resources/images/product/'.$v->image)}}" alt="p1">
                </div>
                <div class="details pt-6 pb-4 px-2 flex justify-between">
                    <span>
                        {{$v->name}}
                    </span>
                    <span class="text-sm text-gray-300/60"> {{$v->weight}} لیتری / <a href="{{route('showCat', ['prefix' => $v->prefix])}}" class="transition ease-in-out delay-100 text-red-500/60 hover:text-red-500"> {{$v->Category->name}} </a> </span>
                </div>
                <div class="show relative">
                    <div class="absolute w-full items-center flex justify-between">
                        <a href="{{route('showProd', ['id' => $v->id])}}" class="text-sm rounded-full transition ease-in-out delay-100 bg-red-700/30 hover:bg-red-700 px-4 py-2">
                            مشاهده محصول
                        </a>
                        <span class="text-sm text-neutral-300/60 inline-flex items-center">
                            {{$v->prefix}}
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h15m-16.5 7.5h15m-1.8-13.5-3.9 19.5m-2.1-19.5-3.9 19.5" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection

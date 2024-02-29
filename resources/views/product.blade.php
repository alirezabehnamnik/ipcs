@extends('layouts.app')

@section('content')

<div class="container mx-auto p-14 md:mt-48 mt-0 bg-neutral-800 rounded-lg">

    <div class="bg-neutral-900/70 rounded-full py-2 px-6 inline-flex w-full mb-8">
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
    </div>

    <div class="grid grid-cols-3 gap-4">
        <div>
            asdf
        </div>
        <div>
            <div class="w-full p-8 m-auto">
                <img src="{{Vite::asset('resources/images/product/'.$data->image)}}" class="h-96" alt="">
            </div>
        </div>
        <div>
            asdasd
        </div>
    </div>
</div>

@endsection

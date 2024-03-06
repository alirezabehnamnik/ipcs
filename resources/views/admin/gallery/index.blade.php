@extends('layouts.admin')

@section('content')

@if(session('success'))
    <div x-data="{ show: true }" x-show="show" class="relative top-0 right-0 mb-8">
        <div class="bg-green-500 text-white py-2 px-4 rounded-lg">
            {{ session('success') }}
        </div>
    </div>
@endif

@if(session('error'))
    <div x-data="{ show: true }" x-show="show" class="relative top-0 right-0 mb-8">
        <div class="bg-red-500 text-white py-2 px-4 rounded-lg">
            {{ session('error') }}
        </div>
    </div>
@endif

<a href="{{route('admin.gallery.add')}}" class="mb-4 px-5 py-2.5 text-sm font-medium text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
    <svg class="w-5 h-5 text-gray-800 dark:text-white me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5"/>
    </svg>
    افزودن
</a>
<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-neutral-500 dark:text-neutral-400">
        <thead class="text-xs text-neutral-700 uppercase bg-neutral-50 dark:bg-neutral-700 dark:text-neutral-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    نام
                </th>
                <th scope="col" class="px-6 py-3">
                    مکان
                </th>
                <th scope="col" class="px-6 py-3">
                    تصویر گالری
                </th>
                <th scope="col" class="px-6 py-3">
                    توضیحات
                </th>
                <th scope="col" class="px-6 py-3">
                    <span class="sr-only">Edit</span>
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $v)
                <tr class="bg-white border-b dark:bg-neutral-800 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-600">
                    <th scope="row" class="px-6 py-4 font-medium text-neutral-900 whitespace-nowrap dark:text-white">
                        {{$v->name}}
                    </th>
                    <td class="px-6 py-4">
                        {{$v->location}}
                    </td>
                    <td class="px-6 py-4">
                        <img src="{{Vite::asset('resources/images/gallery/'.$v->avatar)}}" class="h-24" alt="">
                    </td>
                    <td class="px-6 py-4">
                        {{$v->description}}
                    </td>
                    <td class="px-6 py-4 text-left whitespace-nowrap">
                        <a href="{{route('admin.gallery.edit', ['id' => $v->id])}}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline"> وایریش </a>
                        /
                        <a href="{{route('admin.gallery.delete', ['id' => $v->id])}}" class="font-medium text-red-600 dark:text-red-500 hover:underline"> حذف </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>


@endsection

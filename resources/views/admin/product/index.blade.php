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

<a href="{{route('admin.product.add')}}" class="mb-4 px-5 py-2.5 text-sm font-medium text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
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
                    دسته بندی
                </th>
                <th scope="col" class="px-6 py-3">
                    برند
                </th>
                <th scope="col" class="px-6 py-3">
                    کد
                </th>
                <th scope="col" class="px-6 py-3">
                    عکس
                </th>
                <th scope="col" class="px-6 py-3">
                    توضیحات
                </th>
                <th scope="col" class="px-6 py-3">
                    مقدار
                </th>
                <th scope="col" class="px-6 py-3">
                    نمایش در اسلایدر؟
                </th>
                <th scope="col" class="px-6 py-3">
                    برترین محصول
                </th>
                <th scope="col" class="px-6 py-3">
                    وضعیت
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
                        <a href="{{route('showProd', ['id' => $v->id])}}" target="_blank">
                            {{$v->name}}
                        </a>
                    </th>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{$v->Category->name}}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        {{$v->Brand->name}}
                    </td>
                    <td class="px-6 py-4">
                        {{$v->prefix}}
                    </td>
                    <td class="px-6 py-4">
                        <img src="{{Vite::asset('resources/images/product/'.$v->image)}}" class="h-24" alt="">
                    </td>
                    <td class="px-6 py-4">
                        {{$v->description}}
                    </td>
                    <td class="px-6 py-4">
                        {{$v->weight}}
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{route('admin.product.slider', ['id' => $v->id])}}">
                            @if ($v->slider)
                                <svg class="w-6 h-6 text-green-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M2 12a10 10 0 1 1 20 0 10 10 0 0 1-20 0Zm13.7-1.3a1 1 0 0 0-1.4-1.4L11 12.6l-1.8-1.8a1 1 0 0 0-1.4 1.4l2.5 2.5c.4.4 1 .4 1.4 0l4-4Z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                <svg class="w-6 h-6 text-red-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M2 12a10 10 0 1 1 20 0 10 10 0 0 1-20 0Zm7.7-3.7a1 1 0 0 0-1.4 1.4l2.3 2.3-2.3 2.3a1 1 0 1 0 1.4 1.4l2.3-2.3 2.3 2.3a1 1 0 0 0 1.4-1.4L13.4 12l2.3-2.3a1 1 0 0 0-1.4-1.4L12 10.6 9.7 8.3Z" clip-rule="evenodd"/>
                                </svg>
                            @endif
                        </a>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{route('admin.product.top', ['id' => $v->id])}}">
                            @if ($v->top)
                                <svg class="w-6 h-6 text-green-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M2 12a10 10 0 1 1 20 0 10 10 0 0 1-20 0Zm13.7-1.3a1 1 0 0 0-1.4-1.4L11 12.6l-1.8-1.8a1 1 0 0 0-1.4 1.4l2.5 2.5c.4.4 1 .4 1.4 0l4-4Z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                <svg class="w-6 h-6 text-red-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M2 12a10 10 0 1 1 20 0 10 10 0 0 1-20 0Zm7.7-3.7a1 1 0 0 0-1.4 1.4l2.3 2.3-2.3 2.3a1 1 0 1 0 1.4 1.4l2.3-2.3 2.3 2.3a1 1 0 0 0 1.4-1.4L13.4 12l2.3-2.3a1 1 0 0 0-1.4-1.4L12 10.6 9.7 8.3Z" clip-rule="evenodd"/>
                                </svg>
                            @endif
                        </a>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{route('admin.product.stock', ['id' => $v->id])}}">
                            @if ($v->stock)
                                <span class="bg-green-100 text-green-800 text-xs font-medium px-3.5 py-1 rounded-full dark:bg-green-900 dark:text-green-300"> موجود در انبار </span>
                            @else
                                <span class="bg-red-100 text-red-800 text-xs font-medium px-3.5 py-1 rounded-full dark:bg-red-900 dark:text-red-300"> ناموجود </span>
                            @endif
                        </a>
                    </td>
                    <td class="px-6 py-4 text-left whitespace-nowrap">
                        <a href="{{route('admin.product.edit', ['id' => $v->id])}}" class="font-medium text-blue-600 dark:text-blue-500 hover:underline"> وایریش </a>
                        /
                        <a href="{{route('admin.product.delete', ['id' => $v->id])}}" class="font-medium text-red-600 dark:text-red-500 hover:underline"> حذف </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>


@endsection

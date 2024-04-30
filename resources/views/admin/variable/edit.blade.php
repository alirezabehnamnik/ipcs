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

<div class="md:w-6/12 w-full m-auto bg-white rounded-lg shadow dark:border md:mt-0 xl:p-0 dark:bg-neutral-800 dark:border-neutral-700">
    <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
        <h1 class="text-xl font-bold leading-tight tracking-tight text-neutral-900 md:text-2xl dark:text-white">
            ویرایش لینک <span class="bg-red-900/60 text-red-400 rounded-full px-4 text-normal mr-4"> {{$data->title}} </span>
        </h1>
        <form method="POST" class="space-y-4 md:space-y-6" action="{{ route('admin.variable.edit.save', ['id' => $data->id]) }}" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="title" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white"> متن </label>
                <input type="text" value="{{$data->title}}" name="title" id="title" class="bg-neutral-50 border border-neutral-300 text-neutral-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="type" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white"> نوع </label>
                <select name="type" id="type" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                    <option value="1" {{$data->type == 1 ? 'selected' : ''}}> دسترسی سریع </option>
                    <option value="2" {{$data->type == 2 ? 'selected' : ''}}> لینک های مفید </option>
                </select>
                @error('type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="value" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white"> لینک </label>
                <input type="text" value="{{$data->value}}" name="value" id="value" class="bg-neutral-50 border border-neutral-300 text-neutral-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                @error('value')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                ویرایش
            </button>
        </form>
    </div>
</div>

@endsection

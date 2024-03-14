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
            افزودن گالری
        </h1>
        <form method="POST" class="space-y-4 md:space-y-6" action="{{ route('admin.gallery.add.save') }}" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="name" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white"> نام </label>
                <input type="text" name="name" id="name" class="bg-neutral-50 border border-neutral-300 text-neutral-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="location" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white"> مکان </label>
                <input type="text" name="location" id="location" class="bg-neutral-50 border border-neutral-300 text-neutral-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                @error('location')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="prefix" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white"> کد </label>
                <input type="text" name="prefix" id="prefix" class="bg-neutral-50 border border-neutral-300 text-neutral-900 sm:text-sm rounded-lg focus:ring-blue-600 focus:border-blue-600 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required="">
                @error('prefix')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white" for="avatar"> تصویر گالری </label>
                <input name="avatar" class="block w-full text-sm text-neutral-900 border border-neutral-300 rounded-lg cursor-pointer bg-neutral-50 dark:text-neutral-400 focus:outline-none dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400" id="avatar" type="file" accept=".png, .jpg, .jpeg" maxlength="4194304">
                @error('avatar')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white" for="images"> عکس ها </label>
                <input name="images[]" class="block w-full text-sm text-neutral-900 border border-neutral-300 rounded-lg cursor-pointer bg-neutral-50 dark:text-neutral-400 focus:outline-none dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400" id="images" type="file" accept=".png, .jpg, .jpeg" multiple>
                @error('images')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="description" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white"> توضیحات </label>
                <textarea name="description" id="description" rows="4" class="block p-2.5 w-full text-sm text-neutral-900 bg-neutral-50 rounded-lg border border-neutral-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="توضیحات گالری..."></textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"> افزودن </button>
        </form>
    </div>
</div>

@endsection

@extends('layouts.app')

@section('content')

<div class="container mx-auto mt-72 mb-24">
    <div class="w-3/6 bg-neutral-800 shadow-lg rounded-lg min-h-48 m-auto">
        <div class="grid grid-cols-3 gap-4">
            <div>
                <img src="{{Vite::asset('resources/images/spacer.jpeg')}}" class="object-cover object-center h-96 rounded-r-lg" alt="">
            </div>
            <div class="col-span-2 p-4 my-auto">
                <form method="POST" action="{{ route('login') }}" class="max-w-sm mx-auto">
                    @csrf
                    <div class="mb-5">
                        <label for="email" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white"> ایمیل </label>
                        <input type="email" name="email" id="email" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-red-500 focus:border-red-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-red-500 dark:focus:border-red-500" placeholder="reysa@reysin.ir" autofocus required value="{{ old('email') }}" autocomplete="email" />
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="mb-5">
                        <label for="password" class="block mb-2 text-sm font-medium text-neutral-900 dark:text-white"> رمزعبور </label>
                        <input type="password" name="password" id="password" class="bg-neutral-50 border border-neutral-300 text-neutral-900 text-sm rounded-lg focus:ring-red-500 focus:border-red-500 block w-full p-2.5 dark:bg-neutral-700 dark:border-neutral-600 dark:placeholder-neutral-400 dark:text-white dark:focus:ring-red-500 dark:focus:border-red-500" required autocomplete="current-password" />
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="flex justify-between items-start mb-5">
                        <div class="flex mt-2">
                            <div class="inline-flex items-center h-5">
                                <input id="remember" name="remember" type="checkbox" class="w-4 h-4 border border-neutral-300 text-red-600 rounded bg-neutral-50 focus:ring-3 focus:ring-red-300 dark:bg-neutral-700 dark:border-neutral-600 dark:focus:ring-red-600 dark:ring-offset-neutral-800 dark:focus:ring-offset-neutral-800" {{ old('remember') ? 'checked' : '' }} />
                            </div>
                            <label for="remember" class="ms-2 text-sm font-medium text-neutral-900 dark:text-neutral-300"> مرا به خاطر بسپار </label>
                        </div>
                        <button type="submit" class="text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-full text-sm w-full sm:w-auto px-5 py-2.5 text-center"> ورود </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

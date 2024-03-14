@extends('layouts.app')

@section('content')

<div class="container mx-auto p-2 md:p-14 md:mt-28 mt-0 bg-neutral-800 rounded-lg relative">
    <div class="inline-flex items-center justify-center text-white mb-4 title-design mt-24 md:mt-0">
        <svg class="w-6 h-6 text-neutral-800 dark:text-white ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
        </svg>

        <div>
            <span class="text-2xl text-red-300 font-medium pl-12">
                گالری
            </span>
            <br>
            {{$data->name}}
        </div>
    </div>

    <div class="grid gap-4">
        <div id="mainImageContainer">
            <img id="mainImage" class="h-auto m-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/gallery/'.$data->avatar)}}" alt="">
        </div>
        <div class="grid grid-cols-5 gap-4 justify-content-center" id="bottomImages">
            @foreach ($data->images as $v)
                <div class="cursor-pointer">
                    <img class="h-auto max-w-full rounded-lg" src="{{Vite::asset('resources/images/gallery/'.$v)}}" alt="" onclick="changeMainImage(this)">
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-10 p-6 bg-neutral-700/30 rounded-xl relative">
        <div class="inline-flex items-center justify-center text-white mb-4 title-design">
            <svg class="w-6 h-6 text-neutral-800 dark:text-white ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
            </svg>
            <div>
                <span class="text-2xl text-red-300 font-medium pl-12">
                    توضیحات
                </span>
                <br>
                {{$data->name}}
            </div>
        </div>
        <div class="absolute left-0 top-0 p-10">
            <span class="text-lg text-neutral-300/60 inline-flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 ml-2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                {{$data->location}}
            </span>
        </div>
        <p class="p-10">
            {{$data->description}}
        </p>
    </div>

    <style>
        #mainImageContainer {
            overflow: hidden;
        }

        #mainImage {
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .active {
            border: 2px solid rgb(158, 0, 0);
            /* Adjust the border style as needed */
        }
    </style>

    <script>
        function changeMainImage(imageElement) {
            var mainImage = document.getElementById("mainImage");
            var bottomImages = document.querySelectorAll("#bottomImages img");

            // Remove border from all images
            bottomImages.forEach(function(img) {
                img.classList.remove("active");
            });

            // Add border to the clicked image
            imageElement.classList.add("active");

            // Slide animation for main image
            mainImage.style.transform = "scale(0.5)";
            mainImage.style.opacity = 0;
            setTimeout(function() {
                mainImage.src = imageElement.src;
                mainImage.style.transform = "scale(1)";
                mainImage.style.opacity = 1;
            }, 300); // Adjust the time according to the transition duration
        }
    </script>

</div>

@endsection

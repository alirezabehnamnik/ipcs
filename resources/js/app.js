import.meta.glob([
    '../images/**',
    '../fonts/**',
]);

// import jQuery from 'jquery';
// window.$ = jQuery;
// import $ from 'jquery';

import 'flowbite';
import './bootstrap';
import './slider';
import 'owl.carousel';

$(document).ready(function () {
    $('.items-slider').owlCarousel({
        rtl: true,
        loop: true,
        margin: 10,
        autoplay: false,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        dots: false,
        responsive: {
            0: {
                items: 1,
                dots: true
            },
            600: {
                items: 1,
                dots: true
            },
            1000: {
                items: 5
            }
        }
    });

    $('.gallery-slider').owlCarousel({
        rtl: true,
        loop: true,
        margin: 10,
        autoplay: false,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        dots: false,
        responsive: {
            0: {
                items: 1,
                dots: true
            },
            600: {
                items: 1,
                dots: true
            },
            1000: {
                items: 4
            }
        }
    });

    $('.logo-slider').owlCarousel({
        rtl: true,
        loop: true,
        margin: 10,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        items: 1,
    });

    $('.gal-admin-slider').owlCarousel({
        rtl: true,
        loop: false,
        margin: 10,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        nav: false,
        dots: false,
        items: 1,
    });

    $('#fade').fadeIn(1500);

      $(window).on('scroll', function(){
        if($(window).scrollTop() >= $('.main').offset().top) {
            $('.secondNav').addClass('show-side');
            $('.backToTop').addClass('backToTop-show');
        }
        else {
            $('.secondNav').removeClass('show-side');
            $('.backToTop').removeClass('backToTop-show');
        }
    });

    document.querySelectorAll('.product-image-zoom').forEach(item => {
        const img = item.querySelector('img');
        const window = item.querySelector('.zoom-window');
        const toggleBtn = item.querySelector('.zoom-toggle');
        const zoomFactor = 2; // Adjust the zoom factor as needed
        let zoomActive = false;

        toggleBtn.addEventListener('click', () => {
            zoomActive = !zoomActive;
            if (zoomActive) {
                window.style.display = 'block';
                toggleBtn.classList.add('bg-red-900/70');
            } else {
                window.style.display = 'none';
                toggleBtn.classList.remove('bg-red-900/70');
            }
        });

        item.addEventListener('mousemove', (e) => {
            if (zoomActive) {
                const imgRect = img.getBoundingClientRect();
                const x = e.clientX - imgRect.left;
                const y = e.clientY - imgRect.top;
                const newX = x * zoomFactor;
                const newY = y * zoomFactor;

                const bgPosX = `${(newX / imgRect.width) * 100}%`;
                const bgPosY = `${(newY / imgRect.height) * 100}%`;

                window.style.backgroundImage = `url(${img.src})`;
                window.style.backgroundPosition = `${bgPosX} ${bgPosY}`;
                window.style.backgroundSize = `${imgRect.width * zoomFactor}px ${imgRect.height * zoomFactor}px`;

                window.style.display = 'block';
            }
        });

        item.addEventListener('mouseleave', () => {
            if (!zoomActive) {
                window.style.display = 'none';
            }
        });
    });



});

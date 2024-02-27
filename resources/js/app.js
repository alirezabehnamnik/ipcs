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
});

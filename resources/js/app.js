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
    $('.owl-carousel').owlCarousel({
        rtl: true,
        loop: true,
        margin: 10,
        autoplay: false,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 1
            },
            1000: {
                items: 5
            }
        }
    });
    $('#fade').fadeIn(1500);

      $(window).on('scroll', function(){
        if($(window).scrollTop() >= $('.main').offset().top) {
            $('.secondNav').addClass('show-side');
        }
        else {
            $('.secondNav').removeClass('show-side');
        }
    });
});

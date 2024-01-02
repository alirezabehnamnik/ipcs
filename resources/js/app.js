import.meta.glob([
    '../images/**',
]);

import jQuery from 'jquery';
window.$ = jQuery;

import 'flowbite';
import './bootstrap';

$(document).ready(function () {
    $('#fade').fadeIn(3500);

    $('.your-slider').slick({
        autoplay: true, // Enable autoplay
        autoplaySpeed: 1000, // Set autoplay speed (adjust as needed)
        slidesToShow: 1,
        slidesToScroll: 1
    });
});


import.meta.glob([
    '../images/**',
    '../fonts/**',
]);

import jQuery from 'jquery';
window.$ = jQuery;

import 'flowbite';
import './bootstrap';
import './slider';

$(document).ready(function () {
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

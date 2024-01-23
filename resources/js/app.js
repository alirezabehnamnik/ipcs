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
    $('#fade').fadeIn(3500);
});

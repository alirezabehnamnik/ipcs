import.meta.glob([
    '../images/**',
]);

import jQuery from 'jquery';
window.$ = jQuery;

import 'flowbite';
import './bootstrap';

$(document).ready(function () {
    $('#fade').fadeIn(3500);
});

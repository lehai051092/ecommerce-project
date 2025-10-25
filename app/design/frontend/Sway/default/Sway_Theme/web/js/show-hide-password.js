define([
    'jquery',
], function ($) {
    'use strict';

    $.widget('sway.showHidePassword', {
        _create: function () {
            var wrapper = this.element;
            wrapper.on('click', '.icon-show-password, .icon-hide-password', function (e) {
                $(this).siblings('.icon-show-password, .icon-hide-password').css('display', 'block');
                $(this).css('display', 'none');
                wrapper.find('.input-password').prop('type', $(this).hasClass('icon-show-password') ? 'text' : 'password');
            });
        },
    });

    return $.sway.showHidePassword;
});

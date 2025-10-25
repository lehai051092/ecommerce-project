define([
    'jquery',
], function ($) {
    'use strict';

    $.widget('sway.clickHotkeys', {
        _create: function () {
            this.element.on('click', function (e) {
               var hotkey = e.target.closest('.hotkey-search-term');
               if (hotkey) {
                   var value = hotkey.textContent.trim();
                   $('#search').val(value);
                   $('#search_mini_form').submit();
               }
            });
        },
    });

    return $.sway.clickHotkeys;
});

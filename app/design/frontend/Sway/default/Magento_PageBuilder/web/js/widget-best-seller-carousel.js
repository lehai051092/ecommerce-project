define([
    'jquery',
], function ($) {
    'use strict';

    $.widget('sway.swayWidgetBestSellerCarousel', {
        _create: function () {
            $(document).ready(function() {
                $('.sway-product-info .sway-product-description > p').each(function() {
                    var maxLength = 20;
                    var text = $(this).text();

                    if (text.length > maxLength) {
                        var shortenedText = text.substring(0, maxLength) + '...';
                        $(this).text(shortenedText);
                    }
                });
            });

        },
    })
    ;

    return $.sway.swayWidgetBestSellerCarousel;
})
;

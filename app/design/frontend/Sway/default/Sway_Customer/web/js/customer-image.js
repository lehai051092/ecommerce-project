define([
    'jquery',
    'mage/translate'
], function ($) {
    'use strict';

    $.widget('sway.customerImage', {
        _create: function () {
            $('#customer_image_input').on('change', function (e) {
                var reader = new FileReader();

                reader.onload = function () {
                    var output = document.getElementById('customer_image');
                    output.src = reader.result;
                }

                reader.readAsDataURL(e.target.files[0]);
            });
        },
    });

    return $.sway.customerImage;
});

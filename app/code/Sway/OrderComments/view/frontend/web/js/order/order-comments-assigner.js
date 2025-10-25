define([
    'jquery'
], function ($) {
    'use strict';

    return function (paymentMethod) {

        if (paymentMethod['extension_attributes'] === undefined) {
            paymentMethod['extension_attributes'] = {};
        }
        var id = jQuery(".payment-method._active").find("input.radio").val();
        paymentMethod['extension_attributes']['comments'] = jQuery('textarea#'+id).val();
    };
});

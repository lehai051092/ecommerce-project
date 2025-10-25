define([
    'jquery',
    'mage/utils/wrapper',
], function ($, wrapper, ordercommentAssigner) {
    'use strict';

    return function (placeOrderAction) {
        return wrapper.wrap(placeOrderAction, function (originalAction, messageContainer, paymentData) {
            if (paymentData['extension_attributes'] === undefined) {
                paymentData['extension_attributes'] = {};
            }
            var id = $(".payment-method._active").find("input.radio").val();
            paymentData['extension_attributes']['comments'] = $('textarea.input-text.sway_order_comments').val();

            return originalAction(messageContainer, paymentData);
        });
    };
});

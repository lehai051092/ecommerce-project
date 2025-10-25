define([
    'jquery',
    'mage/utils/wrapper'
], function ($, wrapper) {
    'use strict';

    return function (selectPaymentMethodAction) {
        return wrapper.wrap(selectPaymentMethodAction, function (originalAction, paymentMethod) {
            if (paymentMethod['extension_attributes'] === undefined) {
                paymentMethod['extension_attributes'] = {};
            }
            paymentMethod['extension_attributes']['comments']= $('textarea.input-text.sway_order_comments').val();

            return originalAction(paymentMethod);
        });
    };
});

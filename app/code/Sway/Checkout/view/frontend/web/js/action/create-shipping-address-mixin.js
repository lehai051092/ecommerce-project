define([
    'jquery',
    'mage/utils/wrapper',
    'mage/url',
    'Magento_Checkout/js/model/quote',
    'Amasty_CheckoutCore/js/action/get-totals',
], function ($, wrapper, url, quote, totalsProcessor) {
    'use strict';

    return function (createShippingAddress) {

        return wrapper.wrap(createShippingAddress, function (originalAction) {
            return originalAction();
        });
    };
});

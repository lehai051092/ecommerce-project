define([
    'ko',
    'jquery',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/checkout-data',
    'mage/url',
    'Amasty_CheckoutCore/js/action/get-totals',
], function (
    ko,
    $,
    quote,
    checkoutData,
    url,
    totalsProcessor
) {
    'use strict';

    return {
        isAddressEditable: ko.observable(),
        isShippingMethodEditable: ko.observable(),
        addressEditFormData: ko.observable()
    }
});

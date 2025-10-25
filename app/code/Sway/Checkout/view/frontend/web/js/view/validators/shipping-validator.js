define([
    'uiComponent',
    'Magento_Checkout/js/model/payment/additional-validators',
    'Sway_Checkout/js/model/payment-validators/shipping-validator'
], function (Component, additionalValidators, shippingValidator) {
    'use strict';

    additionalValidators.registerValidator(shippingValidator);

    return Component.extend({});
});

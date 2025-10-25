define([
    'jquery',
    'mage/utils/wrapper',
    'Magento_Checkout/js/model/quote'
], function ($, wrapper, quote) {
    'use strict';

    return function (setShippingInformationAction) {

        return wrapper.wrap(setShippingInformationAction, function (originalAction) {
            // var shippingAddress = quote.shippingAddress();
            // if (shippingAddress['extension_attributes'] === undefined) {
            //     shippingAddress['extension_attributes'] = {};
            // }
            //
            // var attribute = shippingAddress.customAttributes.find(
            //     function (element) {
            //         return element.attribute_code === 'custom_field';
            //     }
            // );
            // console.log('shippingAddress', shippingAddress);
            // shippingAddress['extension_attributes']['custom_field'] = attribute.value;
            // pass execution to original action ('Magento_Checkout/js/action/set-shipping-information')
            return originalAction();
        });
    };
});

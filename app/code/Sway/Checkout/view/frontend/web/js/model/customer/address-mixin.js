define([
    'ko',
    'mage/utils/wrapper',
    'Magento_Checkout/js/model/quote'
], function (ko, wrapper, quote) {
    'use strict';

    return function (address) {
        let selectedItem = quote.getSelectedCartItem();

        return wrapper.wrap(address, function (originalAddress, addressData) {
            var addressItem = originalAddress(addressData);
            addressItem.visible = ko.observable(true);

            return addressItem;
        });
    };
});

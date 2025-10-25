define([
    'Magento_Checkout/js/model/quote'
], function (quote) {
    'use strict';

    return function (payload) {
        payload.addressInformation['extension_attributes'] = {
            'quote_item_id': quote.getSelectedCartItem().item_id
        };
        return payload;
    };
});

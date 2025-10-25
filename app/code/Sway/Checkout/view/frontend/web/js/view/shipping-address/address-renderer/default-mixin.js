define([
    'ko',
    'jquery',
    'mage/url',
    'mage/storage',
    'uiRegistry',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/checkout-data',
    'Amasty_CheckoutCore/js/action/get-totals',
    'Sway_Checkout/js/model/shipping'
], function (
    ko,
    $,
    url,
    storage,
    uiRegistry,
    quote,
    checkoutData,
    totalsProcessor,
    shipping
) {
    'use strict';

    var mixin = {

        initialize: function () {
            this._super();
            url.setBaseUrl(window.BASE_URL);
        },

        selectAddress: function () {
            var self = this;
            if (!shipping.isAddressEditable()) {
                return false;
            }
            let payload = {
                'address_id': this.address().customerAddressId,
                'quote_item_id': quote.getSelectedCartItem().item_id
            };
            $.ajax({
                method: 'POST',
                url: url.build('sway_checkout/item/SaveShippingInformation'),
                data: payload,
                dataType: "json"
            }).done(
                function (response) {
                    console.log(response);
                    shipping.isAddressEditable(false);
                    totalsProcessor();
                }
            ).fail(
                function (response) {
                    console.log(response);
                }
            );

            this.selectedCartItem().selectedShippingAddressId(this.address().customerAddressId);
            this._super();
        },

        /**
         * Edit address.
         */
        editAddress: function (address, test) {
            shipping.addressEditFormData(address());
            this._super();

        },
    };

    return function (target) {
        return target.extend(mixin);
    };
});

define([
    'jquery',
    'ko',
    'underscore',
    'Magento_Checkout/js/model/quote',
    'Amasty_CheckoutCore/js/model/payment/place-order-state',
    'Amasty_CheckoutCore/js/model/payment/payment-loading'
], function ($, ko, _, quote, placeOrderState, paymentLoader) {
    'use strict';

    return function (Component) {
        return Component.extend({
            initialize: function () {
                this._super();
                var self = this;

                quote.totals.subscribe(function () {
                    var allowed = self._isPlaceOrderActionAllowed();
                    placeOrderState(allowed);
                });

                placeOrderState(self._isPlaceOrderActionAllowed());
            },

            _isPlaceOrderActionAllowed: function () {
                var isAllowed = quote.billingAddress() !== null,
                    extension_attributes;

                _.each(quote.totals().items, function (item) {
                    extension_attributes = item.extension_attributes;
                    if (!extension_attributes
                        || !extension_attributes.selected_shipping_address_id
                        || !extension_attributes.selected_shipping_method
                    ) {
                        isAllowed = false;
                    }
                });
                if (quote.totals() && quote.totals().grand_total > 0) {
                    isAllowed = true;
                } else {
                    isAllowed = false;
                }

                return isAllowed;
            }
        })
    }
});

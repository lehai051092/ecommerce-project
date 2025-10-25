define([
    'jquery',
    'ko',
    'underscore',
    'Magento_Ui/js/form/element/abstract',
    'Sway_Checkout/js/model/shipping',
    'Sway_Customer/js/model/province-data'
], function ($, ko, _, Component, shipping, provinceData) {
    'use strict';

    return Component.extend({
        defaults: {
        },

        /**
         * Init
         */
        initialize: function () {
            var self = this;
            self._super();

            shipping.addressEditFormData.subscribe(function (address) {
                if (!address) {
                    return;
                }
                if (address[self.index]) {
                    self.value(address[self.index]);
                }
                if (self.inputName === 'street[0]' && address['street'] && address['street'][0]) {
                    self.value(address['street'][0]);
                }
            })
        },
    });
});

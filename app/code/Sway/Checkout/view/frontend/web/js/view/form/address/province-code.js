define([
    'jquery',
    'ko',
    'underscore',
    'Magento_Ui/js/form/element/select',
    'Sway_Checkout/js/model/shipping',
    'Sway_Customer/js/model/province-data'
], function ($, ko, _, Component, shipping, provinceData) {
    'use strict';

    return Component.extend({
        defaults: {
            options: provinceData.listProvince,
            value: ko.observable(),
            defaultValue: null
        },

        /**
         * Init
         */
        initialize: function () {
            var self = this;

            self._super();

            self.value.subscribe(function (value) {
                provinceData.selectedProvinceCode(value);
            });

            shipping.addressEditFormData.subscribe(function (address) {
                if (address && address.customAttributes) {
                    var province = address.customAttributes.find(att => att.attribute_code === 'province_code');

                    province && self.value(province.value);
                }
            })
        }
    });
});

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
            options: ko.observableArray([]),
            value: ko.observable(),
            defaultValue: null,
            defaultOptions: null
        },

        /**
         * Init
         */
        initialize: function () {
            var self = this;
            self._super();


            if (this.defaultOptions) {
                this.options(this.defaultOptions);
            }

            self.value.subscribe(function (value) {
                provinceData.selectedDistrictCode(value);
            })
            provinceData.selectedProvince.subscribe(function (province) {
                if (province) {
                    var options = provinceData.getListDistrict().filter(district => district.parent_id === province.id);

                    self.options(options);
                }
            });

            provinceData.listDistrict.subscribe(function () {
                var options = [];
                if (provinceData.selectedProvince()) {
                    options = provinceData.listDistrict().filter(district => district.parent_id === provinceData.selectedProvince().id);
                }

                self.options(options);
            });
        },
    });
});

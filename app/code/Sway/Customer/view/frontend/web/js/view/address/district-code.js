define([
    'jquery',
    'underscore',
    'Magento_Ui/js/form/element/select',
    'ko',
    'Sway_Customer/js/model/province-data'
], function ($, _, Component, ko, provinceData) {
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

            if (this.defaultValue) {
                this.value(this.defaultValue)
            }

            self.value.subscribe(function (value) {
                provinceData.selectedDistrictCode(value);
            })
            provinceData.selectedProvince.subscribe(function (province) {
                var options = provinceData.getListDistrict().filter(district => district.parent_id === province.id);

                self.options(options);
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

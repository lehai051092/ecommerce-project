define([
    'jquery',
    'Magento_Ui/js/form/element/select',
    'ko',
    'Sway_Marketplace/js/model/store-pickup-data'
], function ($, Component, ko, storePickupData) {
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
                storePickupData.selectedDistrict(value)
            })
            storePickupData.selectedProvince.subscribe(function (province) {
                var options = storePickupData.getListDistrict().filter(district => district.parent_id === province.id);
                self.options(options);
            });
        }
    });
});

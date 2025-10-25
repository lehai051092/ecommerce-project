define([
    'jquery',
    'underscore',
    'Magento_Ui/js/form/element/select',
    'ko',
    'Sway_Marketplace/js/model/store-pickup-data'
], function ($, _, Component, ko, storePickupData) {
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
                storePickupData.selectedProvinceCode(value);
            })
            storePickupData.selectedRegion.subscribe(function (region) {
                var options = storePickupData.getListProvince().filter(province => province.parent_id === region.id);
                self.options(options);
            });

            storePickupData.listProvince.subscribe(function () {
                var options = [];
                if (storePickupData.selectedRegion()) {
                    options = storePickupData.listProvince().filter(province => province.parent_id === storePickupData.selectedRegion().id);
                }
                self.options(options);
            });
        },
    });
});

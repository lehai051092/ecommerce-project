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
            defaultValue: null
        },

        /**
         * Init
         */
        initialize: function () {
            var self = this;
            self._super();

            self.value.subscribe(function (value) {
                storePickupData.selectedRegionCode(value);
            });

            self.options = storePickupData.listRegion;
            if (this.defaultValue) {
                this.value(this.defaultValue);
            }
        }
    });
});

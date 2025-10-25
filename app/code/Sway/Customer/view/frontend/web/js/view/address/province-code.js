define([
    'jquery',
    'Magento_Ui/js/form/element/select',
    'ko',
    'Sway_Customer/js/model/province-data'
], function ($, Component, ko, provinceData) {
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
                provinceData.selectedProvinceCode(value);
            });

            self.options = provinceData.listProvince;
            if (this.defaultValue) {
                this.value(this.defaultValue);
            }
        }
    });
});

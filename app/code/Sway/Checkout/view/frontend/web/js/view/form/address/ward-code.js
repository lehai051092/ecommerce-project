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
                provinceData.selectedWard(value)
            })
            provinceData.selectedDistrict.subscribe(function (district) {
                var options = [];
                if (district && district.id) {
                    options = provinceData.getListWard().filter(ward => ward.parent_id === district.id);
                }

                self.options(options);
            });
        }
    });
});

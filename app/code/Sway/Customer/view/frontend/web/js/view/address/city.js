define([
    'jquery',
    'underscore',
    'Magento_Ui/js/form/element/abstract',
    'ko',
    'Sway_Customer/js/model/province-data'
], function ($, _, Component, ko, provinceData) {
    'use strict';

    return Component.extend({
        defaults: {
            options: ko.observableArray([]),
            value: ko.observable(provinceData.selectedProvince())
        },

        /**
         * Init
         */
        initialize: function () {
            var self = this;

            self._super();

            provinceData.selectedProvince.subscribe(function () {
                self.value(provinceData.selectedProvince().label)
            })
        }
    });
});

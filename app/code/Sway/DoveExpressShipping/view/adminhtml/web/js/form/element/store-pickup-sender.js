/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

define([
    'jquery',
    'underscore',
    'uiRegistry',
    'Magento_Ui/js/form/element/select',
    'Sway_DoveExpressShipping/js/form/element/ajax'
], function ($, _, uiRegistry, select, ajax) {
    'use strict';

    return select.extend({
        initialize: function () {
            this._super();
            var storePickup = uiRegistry.get('sway_dove_express_shipping_bill_form.sway_dove_express_shipping_bill_form.general.FK_QUANHUYENGUI');
            var storePickupHide = uiRegistry.get('sway_dove_express_shipping_bill_form.sway_dove_express_shipping_bill_form.general.FK_QUANHUYENGUI_HIDE');

            ajax.handleAjax(this, storePickupHide.value(), storePickup);
        },

        onUpdate: function () {
            var storePickup = uiRegistry.get('sway_dove_express_shipping_bill_form.sway_dove_express_shipping_bill_form.general.FK_QUANHUYENGUI');
            var storePickupHide = uiRegistry.get('sway_dove_express_shipping_bill_form.sway_dove_express_shipping_bill_form.general.FK_QUANHUYENGUI_HIDE');

            ajax.handleAjax(this, storePickupHide.value(), storePickup, 'update');
        },
    });
});

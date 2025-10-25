/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */
define([
    'underscore',
    'jquery'
], function (_, $) {
    'use strict';

    return function (widget) {

        $.widget('mage.catalogAddToCart', widget, {
            /**
             * @param {jQuery} form
             */
            ajaxSubmit: function (form) {
                $('#selected_shipping_address').val($("#address_form :checked").val());
                return this._super(form);
            }
        });

        return $.mage.catalogAddToCart;
    };
});

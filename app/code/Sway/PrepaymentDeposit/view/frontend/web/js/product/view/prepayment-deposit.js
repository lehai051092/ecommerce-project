define([
    'jquery',
    'Magento_Catalog/js/price-utils',
], function($, priceUtils) {
    "use strict";

    $.widget('mage.prepaymentDeposit', {

        options: {
            unitPrice: null
        },

        _create: function() {
            var self = this;

            $('#product_addtocart_form [name="qty"]').on('input', function () {
                self.updatePrice();
            });
            self.updatePrice();
        },

        updatePrice: function () {
            var qty = ~~$('#product_addtocart_form [name="qty"]').val();

            $('#product-attribute-prepayment .price').text(priceUtils.formatPrice(qty * this.options.unitPrice));
        }


    });

    return $.mage.prepaymentDeposit;
});

define([
    'jquery',
], function ($) {
    'use strict';

    var qtyProduct = $('#qty');
    $('.decreaseQty').click(() => {
        const qty = parseInt(qtyProduct.val());
        var newQty = qty - 1;
        if (newQty < 1) {
            newQty = 1;
        }
        qtyProduct.val(newQty).trigger("input");
    })
    $('.increaseQty').click(() => {
        const qty = parseInt(qtyProduct.val());
        var newQty = qty + 1;
        qtyProduct.val(newQty).trigger("input");
    })
    $(window).on('load',function() {
        var newQty = qtyProduct.val();
        qtyProduct.val(newQty).trigger("input");
    });
});

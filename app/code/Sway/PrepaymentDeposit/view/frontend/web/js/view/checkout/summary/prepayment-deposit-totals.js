define([
    'ko',
    'Magento_Checkout/js/view/summary/abstract-total',
    'Magento_Checkout/js/model/quote',
    'Sway_PrepaymentDeposit/js/model/prepayment-deposit'
], function (ko, Component, quote, deposit) {
    "use strict";

    return Component.extend({
        defaults: {
        },

        totals: quote.getTotals(),

        isDisplayed: deposit.selectedPrepaymentDeposit,

        getValue: ko.observable(deposit.depositAmountFormatted),

        getDeposit : function(){
            for (var i in this.totals().total_segments) {
                var total = this.totals().total_segments[i];

                if (total.code === 'prepayment_deposit') {

                    if (total.value !== 0) {
                        return this.getFormattedPrice(total.value);
                    }
                }
            }

            return 0;
        }
    });
});

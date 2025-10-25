define([
    'ko',
    'Magento_Checkout/js/model/quote',
    'Magento_Catalog/js/price-utils'
], function (
    ko,
    quote,
    priceUtils
) {
    'use strict';

    var depositAmount = ko.observable(),
        depositAmountFormatted = ko.observable(),
        selectedPrepaymentDeposit = ko.observable();

    quote.totals.subscribe(function () {
        var extensionAttributes = quote.totals().extension_attributes;
        depositAmount(extensionAttributes.deposit_amount);
        depositAmountFormatted(priceUtils.formatPrice(depositAmount()));
        selectedPrepaymentDeposit(extensionAttributes.use_prepayment_deposit && depositAmount() > 0);
        // selectedPrepaymentDeposit(depositAmount() != 0);
    });

    return {
        depositAmount: depositAmount,
        depositAmountFormatted: depositAmountFormatted,
        selectedPrepaymentDeposit: selectedPrepaymentDeposit
    }
});

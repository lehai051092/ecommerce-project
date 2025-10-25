define([
    'jquery',
    'underscore',
    'uiComponent',
    'ko',
    'mage/url',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/model/full-screen-loader',
    'Sway_PrepaymentDeposit/js/model/prepayment-deposit',
    'Amasty_CheckoutCore/js/action/get-totals',
    'Magento_Checkout/js/action/get-payment-information'
], function (
    $,
    _,
    Component,
    ko,
    url,
    quote,
    fullScreenLoader,
    deposit,
    getTotals,
    getPaymentInformationAction
) {
    'use strict';

    return Component.extend({
        defaults: {
            isSelectPrepaymentDeposit: deposit.selectedPrepaymentDeposit,
            depositAmount: deposit.depositAmount,
            depositAmountFormatted: deposit.depositAmountFormatted,
            depositLabel: ko.observable(),
            isDisable: ko.observable(false),
        },

        /** @inheritdoc */
        initialize: function () {
            this._super();

            this.isSelectPrepaymentDeposit();

            this.isSelectPrepaymentDeposit.subscribe(function () {
                this.updatePrepaymentDeposit();
            }.bind(this));

            this.depositAmountFormatted.subscribe(function () {
                this.depositLabel($.mage.__('Thanh toán trước %1').replace('%1', this.depositAmountFormatted()));
            }.bind(this));
        },

        updatePrepaymentDeposit: function () {
            var updateUrl = url.build('prepayment/deposit/update'),
                payload = {
                    is_selected: ~~this.isSelectPrepaymentDeposit()
                };
            fullScreenLoader.startLoader();
            return $.ajax({
                method: 'POST',
                url: updateUrl,
                dataType: "json",
                data: payload,
            }).done(function (response) {
                getPaymentInformationAction();
                fullScreenLoader.stopLoader();
            }).fail(function (err) {
                fullScreenLoader.stopLoader();
            });
        }
    });
});

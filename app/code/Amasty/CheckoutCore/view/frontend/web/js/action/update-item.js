define(
    [
        'Amasty_CheckoutCore/js/model/resource-url-manager',
        'Magento_Checkout/js/model/totals',
        'Magento_Checkout/js/model/quote',
        'mage/storage',
        'Magento_Checkout/js/model/error-processor',
        'Amasty_CheckoutCore/js/action/recollect-shipping-rates',
        'Magento_Checkout/js/model/payment-service',
        'Magento_Checkout/js/model/payment/method-converter',
        'Magento_Customer/js/customer-data',
        'Amasty_CheckoutCore/js/action/update-items-content',
        'jquery',
        'mage/url',
        'Magento_Checkout/js/model/shipping-service',
    ],
    function (
        resourceUrlManager,
        totals,
        quote,
        storage,
        errorProcessor,
        recollectShippingRates,
        paymentService,
        methodConverter,
        customerData,
        updateItemsContent,
        $,
        url,
        shippingService
    ) {
        "use strict";


        return function (itemId, formData) {

            if (totals.isLoading()) {
                return;
            }

            totals.isLoading(true);
            var selectItem;
            var totalsN = quote.totals();
            $.each(totalsN.items, function (key, item) {
                if (item.item_id == quote.getSelectedCartItem().item_id) {
                    selectItem = item;
                }
            });

            const dataUpdate = JSON.parse('{"' + formData.replace(/&/g, '","').replace(/=/g,'":"') + '"}', function(key, value) { return key===""?value:decodeURIComponent(value) })
            const dataJson = {
                quoteItemId: selectItem.item_id,
                selectedShippingAddressId: selectItem.extension_attributes.selected_shipping_address_id,
                swayDoveExpressPickupStore: selectItem.extension_attributes.sway_dove_express_pickup_store,
                rates: window.checkoutConfig.quoteData.initRates,
                newQty: dataUpdate.qty
            };
            $.ajax({
                url: url.build('sway_dove_express_shipping/check/price'),
                method: 'POST',
                data: dataJson,
                dataType: "json",
                showLoader: true,
                success: function (response) {
                    var ratesNew = response.rates;
                    if (ratesNew) {
                        shippingService.setShippingRates(ratesNew);
                        storage.post(
                            resourceUrlManager.getUrlForUpdateItem(quote),
                            JSON.stringify({
                                itemId: itemId,
                                formData: formData
                            }), false
                        ).done(
                            function (result) {
                                if (!result) {
                                    window.location.reload();
                                }

                                recollectShippingRates();

                                paymentService.setPaymentMethods(methodConverter(result.payment));
                                customerData.reload(['cart']);
                                totals.isLoading(false);
                                updateItemsContent(result.totals);
                            }
                        ).fail(
                            function (response) {
                                errorProcessor.process(response);
                                totals.isLoading(false);
                                setTimeout(function () {
                                    window.location.reload()
                                }, 2000);
                            }
                        );
                    }
                },
                fail: function (error) {
                    console.log(error);
                }
            });


        };
    }
);

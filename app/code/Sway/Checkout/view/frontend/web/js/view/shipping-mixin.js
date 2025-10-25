define([
    'ko',
    'jquery',
    'underscore',
    'mage/storage',
    'Magento_Customer/js/customer-data',
    'Magento_Customer/js/model/address-list',
    'Magento_Customer/js/model/customer/address',
    'Magento_Checkout/js/model/quote',
    'Magento_Checkout/js/checkout-data',
    'mage/url',
    'Amasty_CheckoutCore/js/action/get-totals',
    'Sway_Checkout/js/model/shipping',
    'Magento_Checkout/js/action/create-shipping-address',
    'Magento_Checkout/js/action/select-shipping-address',
    'Sway_Customer/js/model/province-data',
    'Magento_Checkout/js/model/shipping-service',
], function (
    ko,
    $,
    _,
    storage,
    customerData,
    addressList,
    Address,
    quote,
    checkoutData,
    url,
    totalsProcessor,
    shipping,
    createShippingAddress,
    selectShippingAddress,
    provinceData,
    shippingService,
) {
    'use strict';

    var mixin = {
        isSelected: ko.observable(null),

        isAddressEditable: shipping.isAddressEditable,

        isShippingMethodEditable: shipping.isShippingMethodEditable,

        isFormInline: false,

        initialize: function () {
            this._super();

            url.setBaseUrl(window.BASE_URL);
            quote.selectedCartItem.subscribe(function (item) {
                this.isSelected(item.selectedShippingCarrierCode() + '_' + item.selectedShippingMethodCode());
                if (item.extension_attributes) {
                    var provinceCodes = item.extension_attributes.province_ids;
                    var districtCodes = item.extension_attributes.district_ids;
                    var availableShippingMethods = window.checkoutConfig.quoteData.initRates;

                    provinceData.allowedProvinceCodes(provinceCodes);
                    provinceData.allowedDistrictCodes(districtCodes);

                    if (availableShippingMethods.length > 0) {
                        this.handleDoveExpressCheckPrice(item, availableShippingMethods);
                    }
                }
            }, this);

            customerData.get('customer_addresses').subscribe(function (value) {
                var items = [];
                $.each(value.addresses, function (key, item) {
                    items.push(new Address(item));
                });
                addressList(items);
            });

            quote.totals.subscribe(this.updateSelectedCartItem, this);
            quote.selectedCartItem.subscribe(this.updateAddressItemVisible, this);

            // quote.selectedCartItem.subscribe(function (selectedCartItem) {
            //     _.each(shippingService.getShippingRates()(), function (rate) {
            //         var isVisible = true,
            //             allow_shipping_methods = [],
            //             selectedItem = selectedCartItem,
            //             itemAttributes = selectedItem.extension_attributes;
            //
            //         if (itemAttributes.sway_allow_shipping_methods) {
            //             allow_shipping_methods = itemAttributes.sway_allow_shipping_methods.split(',');
            //         }
            //
            //         if (allow_shipping_methods.indexOf(rate.carrier_code) === -1) {
            //             isVisible = false;
            //         }
            //
            //         rate.isVisible = ko.observable(isVisible);
            //     });
            // });
            // shippingService.getShippingRates().subscribe(function (rates) {
            //     _.each(rates, function (rate) {
            //         var isVisible = true,
            //             allow_shipping_methods = [],
            //             selectedItem = quote.selectedCartItem(),
            //             itemAttributes = selectedItem.extension_attributes;
            //
            //             if (itemAttributes.sway_allow_shipping_methods) {
            //                 allow_shipping_methods = itemAttributes.sway_allow_shipping_methods.split(',');
            //             }
            //
            //         if (allow_shipping_methods.indexOf(rate.carrier_code) === -1) {
            //             isVisible = false;
            //         }
            //
            //         rate.isVisible = ko.observable(isVisible);
            //     });
            // })
        },

        handleDoveExpressCheckPrice: function (item, rates) {
            $.ajax({
                url: url.build('sway_dove_express_shipping/check/price'),
                method: 'POST',
                data: {
                    quoteItemId: item.item_id,
                    selectedShippingAddressId: item.extension_attributes.selected_shipping_address_id,
                    swayDoveExpressPickupStore: item.extension_attributes.sway_dove_express_pickup_store,
                    rates: rates,
                },
                dataType: "json",
                showLoader: true,
                success: function (response) {
                    var ratesNew = response.rates;
                    if (ratesNew) {
                        shippingService.setShippingRates(ratesNew);
                    }
                },
                fail: function (error) {
                    console.log(error);
                }
            });
        },

        updateAddressItemVisible: function () {
            var self = this;

            _.each(addressList(), function (addressItem) {
                var isVisible = true,
                    selectedItem = quote.selectedCartItem(),
                    addressExtensionAttributes = addressItem.customAttributes,
                    itemAttributes = selectedItem.extension_attributes,
                    addressProvince = addressExtensionAttributes.find(attribute => attribute.attribute_code === 'province_code'),
                    addressDistrict = addressExtensionAttributes.find(attribute => attribute.attribute_code === 'district_code');
                if (itemAttributes && (itemAttributes.province_ids.length || itemAttributes.district_ids.length)) {
                    if (itemAttributes.province_ids.indexOf(addressProvince.value) === -1
                        && itemAttributes.district_ids.indexOf(addressDistrict.value) === -1
                    ) {
                        isVisible = false;
                    }
                }

                addressItem.visible(isVisible);
            })
        },

        updateSelectedCartItem: function () {
            var totals = quote.totals();

            if (!totals.items || !quote.getSelectedCartItem() || !quote.getSelectedCartItem().item_id) {
                return;
            }
            $.each(totals.items, function (key, item) {
                if (item.item_id === quote.getSelectedCartItem().item_id) {
                    quote.selectedCartItem(item);
                }
            });
        },

        /**
         * @param {Object} shippingMethod
         * @return {Boolean}
         */
        selectShippingMethod: function (shippingMethod) {
            var self = this;
            this._super();

            if (!self.isShippingMethodEditable()) {
                return false;
            }

            this.isSelected(shippingMethod['carrier_code'] + '_' + shippingMethod['method_code']);
            let payload = {
                'quote_item_id': quote.getSelectedCartItem().item_id,
                shipping_carrier_code: shippingMethod['method_code'],
                shipping_method_code: shippingMethod['carrier_code']
            };
            $.ajax({
                method: 'POST',
                url: url.build('sway_checkout/item/SaveShippingInformation'),
                data: payload,
                dataType: "json"
            }).done(
                function (response) {
                    console.log(response);
                    self.isShippingMethodEditable(false);
                    totalsProcessor();
                }
            ).fail(
                function (response) {
                    console.log(response);
                }
            );
            return true;
        },

        clickEditAddress: function () {
            this.isAddressEditable(!this.isAddressEditable());
        },

        clickEditShippingMethod: function () {
            this.isShippingMethodEditable(!this.isShippingMethodEditable());
        },

        saveNewAddress: function () {
            var addressData,
                self = this;

            this.source.set('params.invalid', false);
            this.triggerShippingDataValidateEvent();

            if (!this.source.get('params.invalid')) {
                addressData = this.source.get('shippingAddress');
                // if user clicked the checkbox, its value is true or false. Need to convert.
                addressData['save_in_address_book'] = this.saveInAddressBook ? 1 : 0;

                this._saveNewAddress(addressData).done(function () {
                    totalsProcessor();
                    shipping.isAddressEditable(false);
                }).done(function () {
                    shipping.addressEditFormData(null);
                    self.getPopUp().closeModal();
                });

                // self.isNewAddressAdded(true);
            }
        },

        _saveNewAddress: function (newShippingAddress) {
            var payload = {
                shippingAddress: newShippingAddress,
                quoteItemId: quote.getSelectedCartItem().item_id
            };
            return $.ajax({
                method: 'POST',
                url: url.build('sway_checkout/Address/SaveAddress'),
                data: payload,
                dataType: 'json',
                showLoader: true,
                // processData: true,
            });
        },
    };



    return function (target) {
        return target.extend(mixin);
    };
});

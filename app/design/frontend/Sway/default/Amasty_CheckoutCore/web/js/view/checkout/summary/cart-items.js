/**
 * Checkout cart items view.
 */
define([
    'ko',
    'Magento_Checkout/js/model/totals',
    'Magento_Checkout/js/view/summary/cart-items',
    'Magento_Checkout/js/model/quote'
], function (ko, totals, Component, quote) {
    'use strict';

    return Component.extend({
        defaults: {
            template: 'Amasty_CheckoutCore/checkout/summary/cart-items'
        },

        itemsQty: ko.observable(),

        selectedItem: quote.selectedCartItem,
        selectedGroup: ko.observable(),
        itemGroups: ko.observableArray([]),

        initialize: function () {
            this._super();
            var self = this;

            this.itemsQty(this.getItemsQty());
            totals.totals.subscribe(function () {
                this.itemsQty(this.getItemsQty());
            }, this);
            this.items.subscribe(function (items) {
                let itemGroups = []

                items.forEach(function (item) {
                    let extension_attributes = item.extension_attributes;
                    item.selectedShippingAddressId = ko.observable(extension_attributes.selected_shipping_address_id);
                    item.selectedShippingMethodCode = ko.observable(extension_attributes.selected_shipping_method);
                    item.selectedShippingCarrierCode = ko.observable(extension_attributes.selected_shipping_carrier_code);
                    item.errorMessages = ko.observable([]);

                    const found = itemGroups.find((element) => element.location_id === extension_attributes.location_id && element.store_id === extension_attributes.store_id);
                    if (!found) {
                        let groupItems = items.filter((element) => element.extension_attributes.location_id === extension_attributes.location_id && element.extension_attributes.store_id === extension_attributes.store_id);
                        let group_code;

                        if (extension_attributes.location_id) {
                            group_code = extension_attributes.location_id + '_' + extension_attributes.store_id;
                        } else {
                            group_code = 0 + '_' + extension_attributes.store_id;
                        }
                        itemGroups.push({
                            'location_id': extension_attributes.location_id,
                            'location_name': extension_attributes.location_name,
                            'store_id': extension_attributes.store_id,
                            'store_name': extension_attributes.store_name || 'Sway',
                            'items': groupItems,
                            'group_code': group_code,
                            'shop_url': extension_attributes.shop_url
                        })
                    }
                })
                this.itemGroups(itemGroups);
                if (!this.selectedGroup()) {
                    this.selectedGroup(itemGroups[0]);
                }
            }, this);

            this.selectedGroup.subscribe(function (group) {
                let found = self.selectedItem() && group.items.find((item) => item.item_id === self.selectedItem().item_id);
                if (!found) {
                    this.selectedItem(group.items[0])
                }
            }, this);

            return this;
        },

        getItemsQty: function () {
            return parseFloat(totals.totals().items_qty);
        },

        selectCartItem: function (item) {
            this.selectedItem(item);
        },

        selectCartItemGroup: function (group) {
            var self = this;
            this.selectedGroup(group);
        },
    });
});

define([
    'uiRegistry',
    'Magento_Checkout/js/model/quote'
], function (registry, quote) {
    'use strict';

    return {
        /**
         * Validate checkout shipping step
         *
         * @returns {Boolean}
         */
        validate: function (hideError) {
            var isAllowed = true,
                extension_attributes;

            _.each(quote.totals().items, function (item) {
                extension_attributes = item.extension_attributes;
                var errors = [];
                if (extension_attributes && !extension_attributes.selected_shipping_address_id) {
                    errors.push('Chưa chọn địa chỉ nhận hàng');
                }
                if (extension_attributes && !extension_attributes.selected_shipping_method) {
                    errors.push('Chưa chọn phương thức vận chuyển');
                }
                if (!extension_attributes
                    || !extension_attributes.selected_shipping_address_id
                    || !extension_attributes.selected_shipping_method
                ) {
                    isAllowed = false;
                }
                item.errorMessages(errors);
            });

            return isAllowed;
        }
    };
});

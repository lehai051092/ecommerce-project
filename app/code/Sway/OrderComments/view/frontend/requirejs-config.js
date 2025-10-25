var config = {
    config: {
        mixins: {
            'Magento_Checkout/js/action/select-payment-method': {
                'Sway_OrderComments/js/order/select-payment-method-mixin': true
            },
            'Magento_Checkout/js/action/place-order': {
                'Sway_OrderComments/js/order/place-order-mixin': true
            },
            'Magento_Checkout/js/action/set-payment-information': {
                'Sway_OrderComments/js/order/set-payment-information-mixin': true
            }
        }
    }
};

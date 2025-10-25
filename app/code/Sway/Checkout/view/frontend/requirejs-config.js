var amasty_mixin_enabled = !window.amasty_checkout_disabled;

config = {
    config: {
        mixins: {
            'Magento_Checkout/js/view/shipping': {
                'Sway_Checkout/js/view/shipping-mixin': amasty_mixin_enabled
            },
            'Magento_Checkout/js/view/shipping-address/address-renderer/default': {
                'Sway_Checkout/js/view/shipping-address/address-renderer/default-mixin': amasty_mixin_enabled
            },
            'Magento_Checkout/js/view/payment/default': {
                'Sway_Checkout/js/view/payment/method-renderer/default-mixin': amasty_mixin_enabled
            },
            'Magento_Customer/js/model/customer/address': {
                'Sway_Checkout/js/model/customer/address-mixin': true
            },
            // 'Magento_Checkout/js/action/set-shipping-information': {
            //     'Sway_Checkout/js/action/set-shipping-information-mixin': true
            // },
            // 'Magento_Checkout/js/action/create-shipping-address': {
            //     'Sway_Checkout/js/action/create-shipping-address-mixin': true
            // }
        }
    }
};

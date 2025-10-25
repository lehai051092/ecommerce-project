var amasty_mixin_enabled = !window.amasty_checkout_disabled;

config = {
    config: {
        mixins: {
            'Magento_Catalog/js/catalog-add-to-cart': {
                'Sway_AddressPopup/js/catalog-add-to-cart-mixin': true
            }
        }
    }
};

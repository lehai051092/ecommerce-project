define(
    [
        'uiComponent',
        'Magento_Checkout/js/model/payment/renderer-list'
    ],
    function (
        Component,
        rendererList
    ) {
        'use strict';
        rendererList.push(
            {
                type: 'vietqr',
                component: 'Sway_VietQR/js/view/payment/method-renderer/vietqr-method'
            }
        );
        return Component.extend({});
    }
);

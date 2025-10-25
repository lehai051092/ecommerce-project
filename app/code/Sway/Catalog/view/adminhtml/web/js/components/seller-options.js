define([
    'jquery',
    'underscore',
    'uiRegistry',
    'Magento_Ui/js/form/element/select',
    'mage/url'
], function ($, _, uiRegistry, select, url) {
    'use strict';

    return select.extend({

        /**
         * On value change handler.
         *
         * @param {String} agencyId
         */
        onUpdate: function (agencyId) {
            // As `this` context will not be available inside ajax,
            // so either use local variable `self` or prepare the URL outside the `$.ajax`
            var self = this;
            var assignSellerField = uiRegistry.get({ 'index': 'assignseller_field' });

            url.setBaseUrl(self.url);
            var linkUrl = url.build('admin/sway_catalog/seller/options');

            $.ajax({
                url: linkUrl + '?isAjax=true',
                showLoader: true,
                data: {
                    form_key: window.FORM_KEY,
                    agencyId: agencyId
                },
                type: "POST",
                dataType : 'json',
                success: function(response) {
                    if (assignSellerField) {
                        assignSellerField.options(response.sellerList)
                    }
                },
                error: function (error) {
                    console.log('error', error)
                }
            });

            return this._super();
        },
    });
});

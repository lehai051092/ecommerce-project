define([
    'jquery',
    'Magento_Ui/js/modal/confirm',
    'Magento_Customer/js/customer-data',
    'jquery-ui-modules/widget'

], function ($, confirmation,customerData) {
    'use strict';
    var self;
    $.widget('mage.ajaxWishlist', {

        _create: function () {
            this._bind();

        },

        _bind: function () {
            self = this;
            $('body').on('click', '[data-action="wishlist-actions"]', this._wishlistAction);
        },

        _wishlistAction: function (event) {
            var productId = $(this).attr('data-product-id'),
                urlkey = window.location.origin + "/rest/V2/wishlist/ajax-wishlist-api/?productId=" + productId;

            self._ajaxcall(urlkey);


        },

        _ajaxcall: function (urlkey) {

            $.ajax({
                type: "GET",
                dataType: "json",
                url: urlkey,
            }).done(function (data) {

                if (data !== true) {
                    confirmation({
                        title: 'Vui lòng hãy đăng nhập',
                        content: 'Bạn phải đăng nhập hoặc đăng ký để thêm các mục vào danh sách yêu thích',
                        actions: {
                            confirm: function () {
                                window.location.href = window.location.origin + "/customer/account/login";
                            },
                        }
                    });
                }
                customerData.reload(['wishlist'], true);
            });
        }

    });
    return $.mage.ajaxWishlist;
});

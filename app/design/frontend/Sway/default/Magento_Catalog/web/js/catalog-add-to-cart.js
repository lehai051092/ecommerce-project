/**
 * Copyright © Magento, Inc. All rights reserved.
 * See COPYING.txt for license details.
 */

define([
    'jquery',
    'mage/translate',
    'underscore',
    'Magento_Catalog/js/product/view/product-ids-resolver',
    'Magento_Catalog/js/product/view/product-info-resolver',
    'Magento_Customer/js/customer-data',
    'Magento_Customer/js/model/authentication-popup',
    'Magento_Ui/js/modal/modal',
    'Sway_AddressPopup/js/model/update_address',
    'jquery-ui-modules/widget'
], function ($, $t, _, idsResolver, productInfoResolver,customerData,auth,modal,customerAddress ) {
    'use strict';

    $.widget('mage.catalogAddToCart', {
        options: {
            processStart: null,
            processStop: null,
            bindSubmit: true,
            minicartSelector: '[data-block="minicart"]',
            messagesSelector: '[data-placeholder="messages"]',
            productStatusSelector: '.stock.available',
            addToCartButtonSelector: '.action.tocart',
            addToCartButtonDisabledClass: 'disabled',
            addToCartButtonTextWhileAdding: '',
            addToCartButtonTextAdded: '',
            addToCartButtonTextDefault: '',
            productInfoResolver: productInfoResolver
        },

        /** @inheritdoc */
        _create: function () {
            if (this.options.bindSubmit) {
                this._bindSubmit();
            }
            $(this.options.addToCartButtonSelector).prop('disabled', false);
        },

        /**
         * @private
         */
        _bindSubmit: function () {
            var self = this;

            if (this.element.data('catalog-addtocart-initialized')) {
                return;
            }

            this.element.data('catalog-addtocart-initialized', 1);
            this.element.on('submit', function (e) {
                e.preventDefault();
                self.submitForm($(this));
            });
        },

        /**
         * @private
         */
        _redirect: function (url) {
            var urlParts, locationParts, forceReload;

            urlParts = url.split('#');
            locationParts = window.location.href.split('#');
            forceReload = urlParts[0] === locationParts[0];

            window.location.assign(url);

            if (forceReload) {
                window.location.reload();
            }
        },

        /**
         * @return {Boolean}
         */
        isLoaderEnabled: function () {
            return this.options.processStart && this.options.processStop;
        },

        /**
         * Handler for the form 'submit' event
         *
         * @param {jQuery} form
         */
        submitForm: function (form) {
            var self = this;

            if (!this.isLoggedIn()) {
                auth.showModal();
                return;
            } else {
                var self = this;
                var options = {
                    type: 'popup',
                    responsive: true,
                    title: $t('Chọn địa chỉ giao hàng'),
                    modalClass: 'add_cart-address-modal',
                    buttons: [{
                        class: 'modal-close action-cancel',
                        text: $t('Skip'),
                        click: function () {
                            this.closeModal();
                        }
                    },
                        {
                            class: 'save-address action-success',
                            text: $t('Ok'),
                            click: function (event) {
                                self.ajaxSubmit(form);
                                this.closeModal();

                            }
                        }
                    ]
                };
                var optionsAddressAdd = {
                    type: 'popup',
                    responsive: true,
                    modalClass: 'save-new-address',
                    title: $t('Thêm địa chỉ mới'),
                    clickableOverlay: true,
                    buttons: [
                        {
                            class: 'modal-close action-cancel',
                            text: $t('Go back'),
                            click: function () {
                                this.closeModal();
                            }
                        },
                        {
                            class: 'save-new-address action-success',
                            text: $t('Save address'),
                            click: function (event) {
                                if ( $('.address_add_form').validation('isValid')){
                                    var self = this;
                                    $.ajax({
                                        url: 'address/create/index/',
                                        data: {
                                            firstname: $("#firstname").val(),
                                            lastname: $("#lastname").val(),
                                            phone: $("#phone").val(),
                                            street: $("#street").val(),
                                            wardValue: $("#ward").find(':selected').data('code'),
                                            wardName: $("#ward").find(':selected').data('name'),
                                            districtValue: $("#district").find(':selected').data('code'),
                                            districtName: $("#district").find(':selected').data('name'),
                                            provinceValue: $("#city").find(':selected').data('code'),
                                            provinceName: $("#city").find(':selected').data('name'),
                                            regionForId: $("#city").find(':selected').data('regions')
                                        },
                                        type: 'POST',
                                        dataType: 'json',
                                        success: function (response) {
                                            customerAddress.addressList(response.addressItem);
                                            customerAddress.selected(response.selected.entity_id);
                                            $('textarea').val('');
                                            $('.save-address').prop('disabled', false);
                                            self.closeModal();
                                        },
                                        error:function (reponse) {

                                        }
                                    });
                                }
                            }
                        }
                    ]
                };

                modal(options, $('#modal-address-content'));
                modal(optionsAddressAdd, $('#modal-address-add'));

                if (customerAddress.addressList().length === 0) {
                    $('.save-address').prop('disabled', true)
                }

                $('#modal-address-content').modal('openModal');

                $("#add_new_address").on('click',function (event) {
                    $('#modal-address-add').modal('openModal');
                })
            }
        },
        isLoggedIn: function (customerInfo) {
            customerInfo = customerInfo || this.getCustomerInfo();

            return customerInfo && customerInfo.firstname;
        },

        /**
         * getCustomerInfo
         */
        getCustomerInfo: function () {
            var customer = customerData.get('customer');

            return customer();
        },


        /**
         * @param {jQuery} form
         */
        ajaxSubmit: function (form) {
            var self = this,
                productIds = idsResolver(form),
                productInfo = self.options.productInfoResolver(form),
                formData;

            $(self.options.minicartSelector).trigger('contentLoading');
            self.disableAddToCartButton(form);
            formData = new FormData(form[0]);

            $.ajax({
                url: form.prop('action'),
                data: formData,
                type: 'post',
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,

                /** @inheritdoc */
                beforeSend: function () {
                    if (self.isLoaderEnabled()) {
                        $('body').trigger(self.options.processStart);
                    }
                },

                /** @inheritdoc */
                success: function (res) {
                    var eventData, parameters;

                    $(document).trigger('ajax:addToCart', {
                        'sku': form.data().productSku,
                        'productIds': productIds,
                        'productInfo': productInfo,
                        'form': form,
                        'response': res
                    });

                    if (self.isLoaderEnabled()) {
                        $('body').trigger(self.options.processStop);
                    }

                    if (res.backUrl) {
                        customerData.reload(['messages']);
                        self.enableAddToCartButton(form, false);
                        return;
                    } else {
                        // $.ajax({
                        //     url: 'address/cart/add/',
                        //     type: 'POST',
                        //     data: {
                        //         address_id: $("#address_form :checked").val(),
                        //         product_id:  $("#modal-address-content .product_id").val()
                        //     },
                        //     dataType: 'json',
                        //     success: function (response) {
                        //     }
                        // });
                    }

                    // if (res.backUrl) {
                    //     eventData = {
                    //         'form': form,
                    //         'redirectParameters': []
                    //     };
                    //     // trigger global event, so other modules will be able add parameters to redirect url
                    //     $('body').trigger('catalogCategoryAddToCartRedirect', eventData);
                    //
                    //     if (eventData.redirectParameters.length > 0 &&
                    //         window.location.href.split(/[?#]/)[0] === res.backUrl
                    //     ) {
                    //         parameters = res.backUrl.split('#');
                    //         parameters.push(eventData.redirectParameters.join('&'));
                    //         res.backUrl = parameters.join('#');
                    //     }
                    //
                    //     self._redirect(res.backUrl);
                    //
                    //     return;
                    // }

                    if (res.messages) {
                        $(self.options.messagesSelector).html(res.messages);
                    }

                    if (res.minicart) {
                        $(self.options.minicartSelector).replaceWith(res.minicart);
                        $(self.options.minicartSelector).trigger('contentUpdated');
                    }

                    if (res.product && res.product.statusText) {
                        $(self.options.productStatusSelector)
                            .removeClass('available')
                            .addClass('unavailable')
                            .find('span')
                            .html(res.product.statusText);
                    }
                    self.enableAddToCartButton(form, true);
                },

                /** @inheritdoc */
                error: function (res) {
                    $(document).trigger('ajax:addToCart:error', {
                        'sku': form.data().productSku,
                        'productIds': productIds,
                        'productInfo': productInfo,
                        'form': form,
                        'response': res
                    });
                },

                /** @inheritdoc */
                complete: function (res) {
                    // if (res.state() === 'rejected') {
                    //     location.reload();
                    // }
                }
            });
        },

        /**
         * @param {String} form
         */
        disableAddToCartButton: function (form) {
            var addToCartButtonTextWhileAdding = this.options.addToCartButtonTextWhileAdding || $t('Adding...'),
                addToCartButton = $(form).find(this.options.addToCartButtonSelector);

            addToCartButton.addClass(this.options.addToCartButtonDisabledClass);
            addToCartButton.find('span').text(addToCartButtonTextWhileAdding);
            addToCartButton.prop('title', addToCartButtonTextWhileAdding);
        },

        /**
         * @param {String} form
         * @param {String} success
         */
        enableAddToCartButton: function (form, success) {
            var addToCartButtonTextAdded = this.options.addToCartButtonTextAdded || $t('Added'),
                self = this,
                addToCartButton = $(form).find(this.options.addToCartButtonSelector);
            if (success) {
                addToCartButton.find('span').text(addToCartButtonTextAdded);
                addToCartButton.prop('title', addToCartButtonTextAdded);
            }

            setTimeout(function () {
                var addToCartButtonTextDefault = self.options.addToCartButtonTextDefault || $t('Add to Cart');

                addToCartButton.removeClass(self.options.addToCartButtonDisabledClass);
                addToCartButton.find('span').text(addToCartButtonTextDefault);
                addToCartButton.prop('title', addToCartButtonTextDefault);
            }, 1000);
        }
    });

    return $.mage.catalogAddToCart;
});

define([
        'jquery',
        'uiComponent',
        'ko',
        'Magento_Customer/js/customer-data',
        'Magento_Customer/js/model/address-list',
        'Sway_AddressPopup/js/model/update_address',
        'mage/url',
    ],
    function ($, Component, ko, customerData,addressList,addressUpdate) {
        'use strict';

        return Component.extend({
            defaults: {
                template: 'Sway_AddressPopup/address',
                addressDefault:ko.observable(),
            },
            initialize: function () {
                this.addressList = ko.observableArray();
                this._super();
                addressUpdate.addressList(this.address);
                addressUpdate.selected(this.selected);

                this.addressList = addressUpdate.addressList;
                this.addressDefault = addressUpdate.selected;

                $(document).on('click', '.expanded', function() {
                    $(this).removeClass('expanded');
                    $('.select-new-address').removeClass('d-none');
                });
            },
            expandSelector: function (e,selector) {
                var expandSelector = $(selector.currentTarget).closest('#address_form').find('.dropdown-el');
                selector.preventDefault();
                selector.stopPropagation();
                $(expandSelector).toggleClass('expanded');
                $('.select-new-address').addClass('d-none');
                $('#'+$(selector.target).attr('for')).prop('checked',true);
            }
        });
    }
);

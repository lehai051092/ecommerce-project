define([
    'jquery',
], function ($) {
    'use strict';

    $.widget('sway.swayConfirmActionOrder', {
        _create: function () {
            $(document).ready(function() {
                $('#sway-actions').find('.sway-action-order').on('click', function (e) {
                    e.preventDefault();
                    var url = $('#sway-actions-url').val();
                    var text = '';
                    if ($(this).hasClass("cancel")) {
                        text = 'Bạn có chắc muốn huỷ đơn hàng này không?';
                    } else {
                        text = 'Bạn có muốn yêu cầu trả hàng hoàn tiền cho đơn hàng này?';
                    }
                    var confirmation = confirm(text);
                    if (confirmation) {
                        window.location.href = url;
                    }
                })

                return false;
            });
        },
    })
    ;

    return $.sway.swayConfirmActionOrder;
})
;

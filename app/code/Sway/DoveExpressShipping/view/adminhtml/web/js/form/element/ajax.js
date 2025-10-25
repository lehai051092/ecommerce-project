define([
    'jquery',
], function ($) {
    return {
        handleAjax: function (obj, storePickupCode, storePickup, type = 'init') {
            var baseUrl = this.handleBaseUrl();

            if (storePickup) {
                $.ajax({
                    url: baseUrl + 'bill/ajax?isAjax=true',
                    showLoader: true,
                    type: 'POST',
                    data: {
                        form_key: window.FORM_KEY,
                        store_pickup_code: (type === "init") ? storePickupCode : null,
                        province_code: (type === "init") ? null : obj.value(),
                        type: type
                    },
                    dataType: 'json',
                    beforeSend: function () {
                        $('#loader').show();
                    },
                    success: function (response) {
                        obj.value(response.province_code);
                        storePickup.options(response.stores);
                        storePickup.value(storePickupCode);
                        $('#loader').hide();
                    },
                    error: function (error) {
                        console.log(error.message);
                        $('#loader').hide();
                    }
                });
            }
        },

        handleBaseUrl: function () {
            var url = window.BASE_URL;
            var parsedUrl = new URL(url);
            var pathname = parsedUrl.pathname;

            pathname = pathname.split('/');
            pathname = pathname.slice(0, 3).join('/') + '/';

            return parsedUrl.origin + pathname;
        },
    };
});

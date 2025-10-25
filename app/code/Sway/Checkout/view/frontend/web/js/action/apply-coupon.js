requirejs(['jquery'], function($){
    $(document).on('click', '.store-coupon', function () {
        if ($('.payment-option.discount-code').hasClass('_active')) {
            return;
        }

        $('#block-discount-heading').trigger('click');
        $('html, body').animate({
            scrollTop: $('#block-discount-heading').offset().top
        }, 500);
    })

    $(document).on('click', '.store-information a', function () {
        window.location = this.href;
    })
});

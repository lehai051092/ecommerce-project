define([
    'jquery',
    'underscore',
    'jquery/ui',
    'Magento_Ui/js/modal/confirm',
    'mage/translate'
], function ($, _) {
    'use strict';

    $.widget('mage.selectBox',{
        _create: function(){
            var self = this;
            $(self.element).click(function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).toggleClass('expanded');
                $('#'+$(e.target).attr('for')).prop('checked',true);
            });
            $(document).click(function() {
                $(self.element).removeClass('expanded');
            });
        }

    });

    return $.mage.selectBox;

});

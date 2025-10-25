define(
    [
        'jquery',
        'underscore',
        'uiComponent',
        'ko',
        'uiRegistry'
    ],
    function (
        $,
        _,
        Component,
        ko,
        registry
    ) {
        'use strict';

        return Component.extend({
            /** @inheritdoc */
            initialize: function () {
                this._super();
            },

            placeOrder: function (data, event) {
                console.log('placeOrder')
            }
        });
    }
);

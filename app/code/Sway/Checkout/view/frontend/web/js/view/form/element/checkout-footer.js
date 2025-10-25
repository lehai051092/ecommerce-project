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
            default: {
                listens: {
                    '.checkout.opcCheckoutFooter.actionsToolbar:click': 'click'
                },
            },

            /** @inheritdoc */
            initialize: function () {
                this._super();
            },

            click: function () {
                console.log('fjdshhfgsidfhysdutfuysdgfsd fsdfgdsfj')
            }
        });
    }
);

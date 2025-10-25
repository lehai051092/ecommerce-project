define([
        'jquery',
        'uiComponent',
        'ko'
    ],
    function ($, Component, ko) {
        'use strict';
        return {
            addressList: ko.observableArray(),
            selected: ko.observable()
        }
    }
);

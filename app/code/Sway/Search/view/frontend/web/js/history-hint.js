define([
        'jquery',
        'uiComponent',
        'ko',
        'mage/url'
    ],
    function ($, Component, ko,url) {
        'use strict';
        return Component.extend({
            defaults: {
                template: 'Sway_Search/history/hint',
            },
            initialize: function () {
                var self = this;
                this.query_search = ko.observableArray();
                this.hasData = ko.observable();
                this._super();
                $.ajax({
                    method: 'GET',
                    url:  url.build("hint/search/index"),
                    dataType: "json"
                }).done(
                    function (response) {
                        self.query_search(response.data);
                        self.hasData(response.data.length > 0);
                    }
                ).fail(
                    function (response) {
                        console.log(response);
                    }
                );
            }
        });
    }
);

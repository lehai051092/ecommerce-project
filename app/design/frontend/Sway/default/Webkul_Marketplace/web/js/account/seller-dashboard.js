/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_Marketplace
 * @author    Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
/*jshint jquery:true*/
define([
    "jquery",
    'mage/translate',
    'Magento_Ui/js/modal/alert',
    'Magento_Ui/js/modal/modal',
    "jquery/ui",
    "https://www.gstatic.com/charts/loader.js"
], function ($, $t, alert, modal) {
    'use strict';
    $.widget('mage.sellerDashboard', {
        options: {
            backUrl: '',
            opacityLow: '0.4',
            opacityHigh: '1',
            ajaxSuccessMessage: $t('Your mail has been sent.'),
            ajaxErrorMessage: $t('There was error during fetching results.'),
            wrongCaptchaErrorMessage: $t('Wrong verification number.'),
            geoGraph: null,
            salesBar: null,
            chartCategory: null,
            chartReviewPrice: null,
            chartReviewValue: null,
            chartReviewQuality: null,
            optionsGeoGraph: {},
            optionsCategory: {legend:{position: 'right'}},
            optionsSalesBar: {bar: {groupWidth: "95%"},legend:{position: 'none'}},
            dataGeoGraph: null,
            dataCategory: null,
            dataSalesBar: null,
            dataReviewPrice: null,
            dataReviewValue: null,
            dataReviewQuality: null,

        },
        _create: function () {
            var self = this;

            google.charts.load('current', {'packages':['corechart','geochart']});
            google.charts.setOnLoadCallback(drawChart);

            function drawChart() {
                self.options.dataGeoGraph = google.visualization.arrayToDataTable(self.options.geoGraph);
                self.options.geoGraph = new google.visualization.GeoChart(document.getElementById('geoGraph'));
                self.options.geoGraph.draw(self.options.dataGeoGraph, self.options.optionsGeoGraph);

                if( self.options.categoryChart)
                {
                    if(self.hasChartData(self.options.categoryChart)) {
                        self.options.dataCategory = google.visualization.arrayToDataTable(self.options.categoryChart);
                        self.options.chartCategory = new google.visualization.PieChart(document.getElementById('categoryChart'));
                        self.options.chartCategory.draw(self.options.dataCategory, self.options.optionsCategory);
                    } else {
                        $("<div class='empty-chart'>"+self.options.noDataFound+"</div>").insertAfter("#categoryChart");
                        $("#categoryChart").remove();
                    }
                }
                if( self.options.salesBar)
                {
                    self.options.dataSalesBar = google.visualization.arrayToDataTable(self.options.salesBar);
                    var view = new google.visualization.DataView(self.options.dataSalesBar);
                    self.options.salesBar = new google.visualization.ColumnChart(document.getElementById('salesBar'));
                    self.options.salesBar.draw(view, self.options.optionsSalesBar);
                }

                if( self.options.reviewPriceChart)
                {
                    if(self.hasChartData(self.options.reviewPriceChart)) {
                        self.options.dataReviewPrice = google.visualization.arrayToDataTable(self.options.reviewPriceChart);
                        self.options.chartReviewPrice = new google.visualization.PieChart(document.getElementById('reviewPriceChart'));
                        self.options.chartReviewPrice.draw(self.options.dataReviewPrice, self.options.optionsCategory);
                    } else {
                        $("<div class='empty-chart'>"+self.options.noDataFound+"</div>").insertAfter("#reviewPriceChart");
                        $("#reviewPriceChart").remove();
                    }
                }
                if( self.options.reviewValueChart)
                {
                    if(self.hasChartData(self.options.reviewValueChart)) {
                        self.options.dataReviewValue = google.visualization.arrayToDataTable(self.options.reviewValueChart);
                        self.options.chartReviewPrice = new google.visualization.PieChart(document.getElementById('reviewValueChart'));
                        self.options.chartReviewPrice.draw(self.options.dataReviewValue, self.options.optionsCategory);
                    } else {
                        $("<div class='empty-chart'>"+self.options.noDataFound+"</div>").insertAfter("#reviewValueChart");
                        $("#reviewValueChart").remove();
                    }
                }
                if( self.options.reviewQualityChart)
                {
                    if(self.hasChartData(self.options.reviewQualityChart)) {
                        self.options.dataReviewQuality = google.visualization.arrayToDataTable(self.options.reviewQualityChart);
                        self.options.chartReviewPrice = new google.visualization.PieChart(document.getElementById('reviewQualityChart'));
                        self.options.chartReviewPrice.draw(self.options.dataReviewQuality, self.options.optionsCategory);
                    } else {
                        $("<div class='empty-chart'>"+self.options.noDataFound+"</div>").insertAfter("#reviewQualityChart");
                        $("#reviewQualityChart").remove();
                    }
                }
            }

            $('body').append($(self.options.mpAskDataSelector));
            $(".wk-category-view").on('click', function () {
                $categoryModal.modal('openModal');
            });
            $(self.options.askQueSelector).on('click', function () {
                $(self.options.askFormInputSelector, self.options.askFormTextareaSelector).removeClass(self.options.mageErrorClass);
                $(self.options.pageWrapperSelector).css('opacity', self.options.opacityLow);
                $(self.options.mpModelPopupSelector).addClass(self.options.showClass);
                $(self.options.mpAskDataSelector).show();
            });

            $(self.options.wkCloseSelector).click(function () {
                $('body').removeClass('_has-modal');
                $('.modals-overlay').remove();
                $(self.options.pageWrapperSelector).css('opacity', self.options.opacityHigh);
                $(self.options.resetBtnSelector).trigger('click');
                $(self.options.mpAskDataSelector).hide();
                $(self.options.askFormValidationFailedSelector).each(function () {
                    $(this).removeClass(self.options.validationFailedSelector);
                });
                $(self.options.askFormValidationAdviceSelector).each(function () {
                    $(this).remove();
                });
            });

            $(self.options.askBtnSelector).click(function () {
                var askDataForm = $(self.options.askFormSelector);
                askDataForm.mage('validation', {});
                if (askDataForm.valid()!=false) {
                    var thisthis = $(this);
                    if (thisthis.hasClass("clickask")) {
                        if (parseInt(self.options.captchaEnableStatus)) {
                            var total = parseInt($(self.options.mpCaptcha1Selector).text()) + parseInt($(self.options.mpCaptcha2Selector).text());
                            var wkMpCaptcha = $(self.options.mpCaptchaSelector).val();
                            if (total != wkMpCaptcha) {
                                $(self.options.mpCaptcha1Selector).text(Math.floor((Math.random()*10)+1));
                                $(self.options.mpCaptcha2Selector).text(Math.floor((Math.random()*100)+1));
                                $(self.options.mpCaptchaSelector).val('');
                                $(self.options.mpCaptchaSelector).addClass(self.options.mageErrorClass);
                                $(this).addClass(self.options.mageErrorClass);
                                $(self.options.askFormErrorMailSelector)
                                    .text(self.options.wrongCaptchaErrorMessage)
                                    .slideDown('slow')
                                    .delay(2000)
                                    .slideUp('slow');
                                return false;
                            }
                        }
                        self.callAjaxFunction(thisthis);
                    }
                    return false;
                }
            });

            $(self.options.mpYearLocationChartSelector).on('click', function () {
                var thisthis = $(this);
                self.callChartAjaxFunction(thisthis, 'location', 'year');
            });

            $('#wk-location-chart-month').on('click', function () {
                var thisthis = $(this);
                self.callChartAjaxFunction(thisthis, 'location', 'month');
            });

            $('#wk-location-chart-week').on('click', function () {
                var thisthis = $(this);
                self.callChartAjaxFunction(thisthis, 'location', 'week');
            });

            $('#wk-location-chart-day').on('click', function () {
                var thisthis = $(this);
                self.callChartAjaxFunction(thisthis, 'location', 'day');
            });

            $('#wk-diagram-chart-year').on('click', function () {
                var thisthis = $(this);
                self.callChartAjaxFunction(thisthis, 'diagram', 'year');
            });

            $('#wk-diagram-chart-month').on('click', function () {
                var thisthis = $(this);
                self.callChartAjaxFunction(thisthis, 'diagram', 'month');
            });

            $('#wk-diagram-chart-week').on('click', function () {
                var thisthis = $(this);
                self.callChartAjaxFunction(thisthis, 'diagram', 'week');
            });

            $('#wk-diagram-chart-day').on('click', function () {
                var thisthis = $(this);
                self.callChartAjaxFunction(thisthis, 'diagram', 'day');
            });

            $('#wk-mp-dashboard-chart-select').change(function () {
                $("#wk-mp-dashboard-chart-select option:selected").each(function () {
                    if ($(this).val() == 'yearly') {
                        var thisthis = $(this);
                        self.callChartAjaxFunction(thisthis, 'location', 'year');
                    } else if ($(this).val() == 'monthly') {
                        var thisthis = $(this);
                        self.callChartAjaxFunction(thisthis, 'location', 'month');
                    } else if ($(this).val() == 'weekly') {
                        var thisthis = $(this);
                        self.callChartAjaxFunction(thisthis, 'location', 'week');
                    } else if ($(this).val() == 'daily') {
                        var thisthis = $(this);
                        self.callChartAjaxFunction(thisthis, 'location', 'day');
                    }
                });
            }).trigger("change");
        },

        callAjaxFunction: function (thisthis) {
            var self = this;
            thisthis.removeClass('clickask');
            $(self.options.mpAskDataSelector).addClass(self.options.mailProcssClass);
            $.ajax({
                url : self.options.ajaxMailSendUrl,
                data : $(self.options.askFormSelector).serialize(),
                type : 'post',
                dataType : 'json',
                success: function (d) {
                    thisthis.addClass('clickask');
                    $(self.options.mpAskDataSelector).removeClass(self.options.mailProcssClass);
                    alert({
                        title: $t('Response'),
                        content: self.options.ajaxSuccessMessage,
                        actions: {
                            always: function () {
                                $(self.options.wkCloseSelector).trigger('click');
                            }
                        }
                    });
                },
                error: function (response) {
                    alert({
                        content: self.options.ajaxErrorMessage,
                        actions: {
                            always: function () {
                                $(self.options.wkCloseSelector).trigger('click');
                            }
                        }
                    });
                }
            });
        },

        callChartAjaxFunction: function (thisthis, chartType, type) {
            var self = this;
            $('body').trigger('processStart');
            $.ajax({
                url : self.options.ajaxChartUrl,
                data : {chartType: chartType, dateType: type},
                type : 'post',
                dataType : 'json',
                success: function (data) {
                    if (chartType == "location") {
                        self.options.dataGeoGraph = google.visualization.arrayToDataTable(data);
                        var view = new google.visualization.DataView(self.options.dataGeoGraph);
                        self.options.geoGraph = new google.visualization.GeoChart(document.getElementById('geoGraph'));
                        self.options.geoGraph.draw(view, self.options.optionsGeoGraph);
                    } else {
                        self.options.dataSalesBar = google.visualization.arrayToDataTable(data);
                        var view = new google.visualization.DataView(self.options.dataSalesBar);
                        self.options.salesBar = new google.visualization.ColumnChart(document.getElementById('salesBar'));
                        self.options.salesBar.draw(view, self.options.optionsSalesBar);
                    }
                    $('body').trigger('processStop');
                },
                error: function (response) {
                    $('body').trigger('processStop');
                    alert({
                        content: self.options.ajaxErrorMessage
                    });
                }
            });
        },
        hasChartData: function (chartData) {
            let flag = false;
            let index = 0;
            for(let row of chartData) {
                if(index>0 && row[1]>0) {
                    flag = true;
                }
                index++;
            }
            return flag;
        }
    });
    return $.mage.sellerDashboard;
});

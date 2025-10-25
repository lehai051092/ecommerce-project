define([
    'jquery',
    'underscore',
    'ko',
    'mage/url'
], function ($, _, ko, urlBuilder) {

    var listProvince = ko.observableArray([]),
        listDistrict = ko.observableArray([]),
        listWard = ko.observableArray([]),
        settingData;

    var provinceData = {
        selectedProvince: ko.observable(),
        selectedProvinceCode: ko.observable(),
        selectedDistrict: ko.observable(),
        selectedDistrictCode: ko.observable(),
        selectedWard: ko.observable(),
        selectedWardCode: ko.observable(),
        allowedProvinceCodes: ko.observableArray([]),
        allowedDistrictCodes: ko.observableArray([]),
        allowedWardCodes: ko.observableArray([]),
        listProvince: listProvince,
        listDistrict: listDistrict,
        listWard: listWard,

        getListProvince: function () {
            return listProvince();
        },

        getListDistrict: function () {
            return listDistrict();
        },
        getListWard: function () {
            return listWard();
        },

        /**
         * @param {Object} settings
         * @constructor
         */
        'Sway_Customer/js/model/province-data': function (settings) {
            listProvince(settings.provinceData.province);
            listDistrict(settings.provinceData.district);
            listWard(settings.provinceData.ward);
            settingData = settings;
        }
    }

    provinceData.selectedProvinceCode.subscribe(function (provinceCode) {
        provinceData.selectedProvince(listProvince().find(item => item.value === provinceCode));
    });
    provinceData.selectedDistrictCode.subscribe(function (districtCode) {
        provinceData.selectedDistrict(listDistrict().find(item => item.value === districtCode));
    });
    provinceData.selectedWardCode.subscribe(function (wardCode) {
        provinceData.selectedWard(listWard().find(item => item.value === wardCode));
    });

    provinceData.allowedProvinceCodes.subscribe(function (allowedProvinceCodes) {
        var provinces = settingData.provinceData.province;
        if (allowedProvinceCodes && allowedProvinceCodes.length) {
            listProvince(provinces.filter(item => allowedProvinceCodes.indexOf(item.value) !== -1));
        } else {
            listProvince(provinces);
        }
    });

    provinceData.allowedDistrictCodes.subscribe(function (allowedDistrictCodes) {
        if (allowedDistrictCodes && allowedDistrictCodes.length) {
            var districts = settingData.provinceData.district,
                allowedProvinceCodes = provinceData.allowedProvinceCodes(),
                allowedProvinces = settingData.provinceData.province.filter(item => allowedProvinceCodes.indexOf(item.value) !== -1),
                allowedDistricts = [];

            _.each(allowedProvinces, function (allowedProvince) {
                var districtOfProvince = districts.filter(item => item.province_code === allowedProvince.value),
                    hasConfigScopeDistrict;

                hasConfigScopeDistrict = districtOfProvince.find(item => allowedDistrictCodes.indexOf(item.value) !== -1);
                if (!hasConfigScopeDistrict) {
                    allowedDistricts = allowedDistricts.concat(districtOfProvince);
                }
            });
            allowedDistricts = allowedDistricts.concat(districts.filter(item => allowedDistrictCodes.indexOf(item.value) !== -1));
            listDistrict(allowedDistricts);
        } else {
            listDistrict(settingData.provinceData.district);
        }
    });

    provinceData.allowedWardCodes.subscribe(function (allowedWardCodes) {
        console.log(settingData.provinceData.ward);
        if (allowedWardCodes && allowedWardCodes.length) {
            var ward = settingData.provinceData.ward,
                allowedProvinceCodes = provinceData.allowedWardCodes(),
                allowedProvinces = settingData.provinceData.province.filter(item => allowedProvinceCodes.indexOf(item.value) !== -1),
                allowedDistricts = [];

            _.each(allowedProvinces, function (allowedProvince) {
                var districtOfProvince = districts.filter(item => item.province_code === allowedProvince.value),
                    hasConfigScopeDistrict;

                hasConfigScopeDistrict = districtOfProvince.find(item => allowedDistrictCodes.indexOf(item.value) !== -1);
                if (!hasConfigScopeDistrict) {
                    allowedDistricts = allowedDistricts.concat(districtOfProvince);
                }
            });
            allowedDistricts = allowedDistricts.concat(districts.filter(item => allowedDistrictCodes.indexOf(item.value) !== -1));
            listDistrict(allowedDistricts);
        } else {
            listWard(settingData.provinceData.ward);
        }
    });

    return provinceData;
})

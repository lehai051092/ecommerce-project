define([
    'jquery',
    'underscore',
    'ko',
    'mage/url'
], function ($, _, ko, urlBuilder) {

    var listRegion = ko.observableArray([]),
        listProvince = ko.observableArray([]),
        listDistrict = ko.observableArray([]),
        settingData;

    var storePickupData = {
        selectedRegion: ko.observable(),
        selectedRegionCode: ko.observable(),
        selectedProvince: ko.observable(),
        selectedProvinceCode: ko.observable(),
        selectedDistrict: ko.observable(),
        selectedDistrictCode: ko.observable(),
        allowedRegionCodes: ko.observableArray([]),
        allowedProvinceCodes: ko.observableArray([]),
        allowedDistrictCodes: ko.observableArray([]),
        listRegion: listRegion,
        listProvince: listProvince,
        listDistrict: listDistrict,

        getListRegion: function () {
            return listRegion();
        },

        getListProvince: function () {
            return listProvince();
        },
        getListDistrict: function () {
            return listDistrict();
        },

        /**
         * @param {Object} settings
         * @constructor
         */
        'Sway_Marketplace/js/model/store-pickup-data': function (settings) {
            listRegion(settings.storePickupData.region);
            listProvince(settings.storePickupData.province);
            listDistrict(settings.storePickupData.district);
            settingData = settings;
        }
    }
    storePickupData.selectedRegionCode.subscribe(function (regionCode) {
        storePickupData.selectedRegion(listRegion().find(item => item.value === regionCode));
    });
    storePickupData.selectedProvinceCode.subscribe(function (provinceCode) {
        storePickupData.selectedProvince(listProvince().find(item => item.value === provinceCode));
    });
    storePickupData.selectedDistrictCode.subscribe(function (districtCode) {
        storePickupData.selectedDistrict(listDistrict().find(item => item.value === districtCode));
    });

    storePickupData.allowedRegionCodes.subscribe(function (allowedRegionCodes) {
        var regions = settingData.storePickupData.region;
        if (allowedRegionCodes && allowedRegionCodes.length) {
            listRegion(regions.filter(item => allowedRegionCodes.indexOf(item.value) !== -1));
        } else {
            listRegion(regions);
        }
    });

    storePickupData.allowedProvinceCodes.subscribe(function (allowedProvinceCodes) {
        if (allowedProvinceCodes && allowedProvinceCodes.length) {
            var provinces = settingData.storePickupData.province,
                allowedRegionCodes = storePickupData.allowedRegionCodes(),
                allowedRegions = settingData.storePickupData.region.filter(item => allowedRegionCodes.indexOf(item.value) !== -1),
                allowedProvinces = [];

            _.each(allowedRegions, function (allowedRegion) {
                var ProvinceOfRegion = provinces.filter(item => item.region_code === allowedRegion.value),
                    hasConfigScopeProvince;

                hasConfigScopeProvince = ProvinceOfRegion.find(item => allowedProvinceCodes.indexOf(item.value) !== -1);
                if (!hasConfigScopeProvince) {
                    allowedProvinces = allowedProvinces.concat(ProvinceOfRegion);
                }
            });
            allowedProvinces = allowedProvinces.concat(provinces.filter(item => allowedProvinceCodes.indexOf(item.value) !== -1));
            listProvince(allowedProvinces);
        } else {
            listProvince(settingData.storePickupData.province);
        }
    });

    storePickupData.allowedDistrictCodes.subscribe(function (allowedDistrictCodes) {
        if (allowedDistrictCodes && allowedDistrictCodes.length) {
            var district = settingData.storePickupData.district,
                allowedRegionCodes = storePickupData.allowedDistrictCodes(),
                allowedRegions = settingData.storePickupData.region.filter(item => allowedRegionCodes.indexOf(item.value) !== -1),
                allowedProvinces = [];

            _.each(allowedRegions, function (allowedRegion) {
                var provinceOfRegion = provinces.filter(item => item.region_code === allowedRegion.value),
                    hasConfigScopeProvince;

                hasConfigScopeProvince = provinceOfRegion.find(item => allowedProvinceCodes.indexOf(item.value) !== -1);
                if (!hasConfigScopeProvince) {
                    allowedProvinces = allowedProvinces.concat(provinceOfRegion);
                }
            });
            allowedProvinces = allowedProvinces.concat(provinces.filter(item => allowedProvinceCodes.indexOf(item.value) !== -1));
            listProvince(allowedProvinces);
        } else {
            listDistrict(settingData.storePickupData.district);
        }
    });

    return storePickupData;
})

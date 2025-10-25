<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\PageBuilder\Api\Data;

interface IPV4Interface
{

    const TIMEZONE = 'timezone';
    const STATE_NAME = 'state_name';
    const START_RANGE = 'start_range';
    const COUNTRY_NAME = 'country_name';
    const CITY_NAME = 'city_name';
    const END_RANGE = 'end_range';
    const IPV4_ID = 'ipv4_id';
    const PUBLIC_KEY = 'public_key';
    const LAT = 'lat';
    const LONG = 'long';
    const COUNTRY_CODE = 'country_code';
    const ZIP_CODE = 'zip_code';

    /**
     * Get ipv4_id
     * @return string|null
     */
    public function getIpv4Id();

    /**
     * Set ipv4_id
     * @param string $ipv4Id
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setIpv4Id($ipv4Id);

    /**
     * Get country_code
     * @return string|null
     */
    public function getCountryCode();

    /**
     * Set country_code
     * @param string $countryCode
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setCountryCode($countryCode);

    /**
     * Get start_range
     * @return string|null
     */
    public function getStartRange();

    /**
     * Set start_range
     * @param string $startRange
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setStartRange($startRange);

    /**
     * Get end_range
     * @return string|null
     */
    public function getEndRange();

    /**
     * Set end_range
     * @param string $endRange
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setEndRange($endRange);

    /**
     * Get public_key
     * @return string|null
     */
    public function getPublicKey();

    /**
     * Set public_key
     * @param string $publicKey
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setPublicKey($publicKey);

    /**
     * Get country_name
     * @return string|null
     */
    public function getCountryName();

    /**
     * Set country_name
     * @param string $countryName
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setCountryName($countryName);

    /**
     * Get state_name
     * @return string|null
     */
    public function getStateName();

    /**
     * Set state_name
     * @param string $stateName
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setStateName($stateName);

    /**
     * Get city_name
     * @return string|null
     */
    public function getCityName();

    /**
     * Set city_name
     * @param string $cityName
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setCityName($cityName);

    /**
     * Get lat
     * @return string|null
     */
    public function getLat();

    /**
     * Set lat
     * @param string $lat
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setLat($lat);

    /**
     * Get long
     * @return string|null
     */
    public function getLong();

    /**
     * Set long
     * @param string $long
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setLong($long);

    /**
     * Get zip_code
     * @return string|null
     */
    public function getZipCode();

    /**
     * Set zip_code
     * @param string $zipCode
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setZipCode($zipCode);

    /**
     * Get timezone
     * @return string|null
     */
    public function getTimezone();

    /**
     * Set timezone
     * @param string $timezone
     * @return \Sway\PageBuilder\IPV4\Api\Data\IPV4Interface
     */
    public function setTimezone($timezone);
}

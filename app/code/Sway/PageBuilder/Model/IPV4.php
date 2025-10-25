<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\PageBuilder\Model;

use Magento\Framework\Model\AbstractModel;
use Sway\PageBuilder\Api\Data\IPV4Interface;

class IPV4 extends AbstractModel implements IPV4Interface
{

    /**
     * @inheritDoc
     */
    public function _construct()
    {
        $this->_init(\Sway\PageBuilder\Model\ResourceModel\IPV4::class);
    }

    /**
     * @inheritDoc
     */
    public function getIpv4Id()
    {
        return $this->getData(self::IPV4_ID);
    }

    /**
     * @inheritDoc
     */
    public function setIpv4Id($ipv4Id)
    {
        return $this->setData(self::IPV4_ID, $ipv4Id);
    }

    /**
     * @inheritDoc
     */
    public function getCountryCode()
    {
        return $this->getData(self::COUNTRY_CODE);
    }

    /**
     * @inheritDoc
     */
    public function setCountryCode($countryCode)
    {
        return $this->setData(self::COUNTRY_CODE, $countryCode);
    }

    /**
     * @inheritDoc
     */
    public function getStartRange()
    {
        return $this->getData(self::START_RANGE);
    }

    /**
     * @inheritDoc
     */
    public function setStartRange($startRange)
    {
        return $this->setData(self::START_RANGE, $startRange);
    }

    /**
     * @inheritDoc
     */
    public function getEndRange()
    {
        return $this->getData(self::END_RANGE);
    }

    /**
     * @inheritDoc
     */
    public function setEndRange($endRange)
    {
        return $this->setData(self::END_RANGE, $endRange);
    }

    /**
     * @inheritDoc
     */
    public function getPublicKey()
    {
        return $this->getData(self::PUBLIC_KEY);
    }

    /**
     * @inheritDoc
     */
    public function setPublicKey($publicKey)
    {
        return $this->setData(self::PUBLIC_KEY, $publicKey);
    }

    /**
     * @inheritDoc
     */
    public function getCountryName()
    {
        return $this->getData(self::COUNTRY_NAME);
    }

    /**
     * @inheritDoc
     */
    public function setCountryName($countryName)
    {
        return $this->setData(self::COUNTRY_NAME, $countryName);
    }

    /**
     * @inheritDoc
     */
    public function getStateName()
    {
        return $this->getData(self::STATE_NAME);
    }

    /**
     * @inheritDoc
     */
    public function setStateName($stateName)
    {
        return $this->setData(self::STATE_NAME, $stateName);
    }

    /**
     * @inheritDoc
     */
    public function getCityName()
    {
        return $this->getData(self::CITY_NAME);
    }

    /**
     * @inheritDoc
     */
    public function setCityName($cityName)
    {
        return $this->setData(self::CITY_NAME, $cityName);
    }

    /**
     * @inheritDoc
     */
    public function getLat()
    {
        return $this->getData(self::LAT);
    }

    /**
     * @inheritDoc
     */
    public function setLat($lat)
    {
        return $this->setData(self::LAT, $lat);
    }

    /**
     * @inheritDoc
     */
    public function getLong()
    {
        return $this->getData(self::LONG);
    }

    /**
     * @inheritDoc
     */
    public function setLong($long)
    {
        return $this->setData(self::LONG, $long);
    }

    /**
     * @inheritDoc
     */
    public function getZipCode()
    {
        return $this->getData(self::ZIP_CODE);
    }

    /**
     * @inheritDoc
     */
    public function setZipCode($zipCode)
    {
        return $this->setData(self::ZIP_CODE, $zipCode);
    }

    /**
     * @inheritDoc
     */
    public function getTimezone()
    {
        return $this->getData(self::TIMEZONE);
    }

    /**
     * @inheritDoc
     */
    public function setTimezone($timezone)
    {
        return $this->setData(self::TIMEZONE, $timezone);
    }
}

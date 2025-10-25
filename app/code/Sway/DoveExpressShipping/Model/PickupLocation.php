<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model;

use Magento\Framework\Model\AbstractModel;
use Sway\DoveExpressShipping\Api\Data\PickupLocationInterface;

class PickupLocation extends AbstractModel implements PickupLocationInterface
{

    /**
     * @inheritDoc
     */
    public function _construct()
    {
        $this->_init(ResourceModel\PickupLocation::class);
    }

    /**
     * @inheritDoc
     */
    public function getPickupLocationId()
    {
        return $this->getData(self::PICKUP_LOCATION_ID);
    }

    /**
     * @inheritDoc
     */
    public function setPickupLocationId($pickupLocationId)
    {
        return $this->setData(self::PICKUP_LOCATION_ID, $pickupLocationId);
    }

    /**
     * @inheritDoc
     */
    public function getParentId()
    {
        return $this->getData(self::PARENT_ID);
    }

    /**
     * @inheritDoc
     */
    public function setParentId($parentId)
    {
        return $this->setData(self::PARENT_ID, $parentId);
    }

    /**
     * @inheritDoc
     */
    public function getCode()
    {
        return $this->getData(self::CODE);
    }

    /**
     * @inheritDoc
     */
    public function setCode($code)
    {
        return $this->setData(self::CODE, $code);
    }

    /**
     * @inheritDoc
     */
    public function getTtId()
    {
        return $this->getData(self::TT_ID);
    }

    /**
     * @inheritDoc
     */
    public function setTtId($ttId)
    {
        return $this->setData(self::TT_ID, $ttId);
    }

    /**
     * @inheritDoc
     */
    public function getName()
    {
        return $this->getData(self::NAME);
    }

    /**
     * @inheritDoc
     */
    public function setName($name)
    {
        return $this->setData(self::NAME, $name);
    }

    /**
     * @inheritDoc
     */
    public function getCodename()
    {
        return $this->getData(self::CODENAME);
    }

    /**
     * @inheritDoc
     */
    public function setCodename($codename)
    {
        return $this->setData(self::CODENAME, $codename);
    }

    /**
     * @inheritDoc
     */
    public function getType()
    {
        return $this->getData(self::TYPE);
    }

    /**
     * @inheritDoc
     */
    public function setType($type)
    {
        return $this->setData(self::TYPE, $type);
    }

    /**
     * @inheritDoc
     */
    public function getRegionCode()
    {
        return $this->getData(self::REGION_CODE);
    }

    /**
     * @inheritDoc
     */
    public function setRegionCode($regionCode)
    {
        return $this->setData(self::REGION_CODE, $regionCode);
    }

    /**
     * @inheritDoc
     */
    public function getProvinceCode()
    {
        return $this->getData(self::PROVINCE_CODE);
    }

    /**
     * @inheritDoc
     */
    public function setProvinceCode($provinceCode)
    {
        return $this->setData(self::PROVINCE_CODE, $provinceCode);
    }

    /**
     * @inheritDoc
     */
    public function getCreatedAt()
    {
        return $this->getData(self::CREATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setCreatedAt($createdAt)
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }

    /**
     * @inheritDoc
     */
    public function getUpdatedAt()
    {
        return $this->getData(self::UPDATED_AT);
    }

    /**
     * @inheritDoc
     */
    public function setUpdatedAt($updatedAt)
    {
        return $this->setData(self::UPDATED_AT, $updatedAt);
    }
}


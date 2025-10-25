<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\VietnamLocation\Model;

use Magento\Framework\Model\AbstractModel;
use Sway\VietnamLocation\Api\Data\VietnamLocationInterface;

class VietnamLocation extends AbstractModel implements VietnamLocationInterface
{

    /**
     * @inheritDoc
     */
    public function _construct()
    {
        $this->_init(ResourceModel\VietnamLocation::class);
    }

    /**
     * @inheritDoc
     */
    public function getVietnamlocationId()
    {
        return $this->getData(self::VIETNAMLOCATION_ID);
    }

    /**
     * @inheritDoc
     */
    public function setVietnamlocationId($vietnamlocationId)
    {
        return $this->setData(self::VIETNAMLOCATION_ID, $vietnamlocationId);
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

    public function getDistrictCode()
    {
        return $this->getData(self::DISTRICT_CODE);
    }

    public function setDistrictCode($districtCode)
    {
        return $this->setData(self::DISTRICT_CODE, $districtCode);
    }
}


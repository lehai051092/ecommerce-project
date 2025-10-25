<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Api\Data;

interface PickupLocationInterface
{

    const PARENT_ID = 'parent_id';
    const TYPE = 'type';
    const UPDATED_AT = 'updated_at';
    const PROVINCE_CODE = 'province_code';
    const PICKUP_LOCATION_ID = 'pickup_location_id';
    const NAME = 'name';
    const TT_ID = 'tt_id';
    const REGION_CODE = 'region_code';
    const CREATED_AT = 'created_at';
    const CODENAME = 'codename';
    const CODE = 'code';

    /**
     * Get pickup_location_id
     * @return string|null
     */
    public function getPickupLocationId();

    /**
     * Set pickup_location_id
     * @param string $pickupLocationId
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setPickupLocationId($pickupLocationId);

    /**
     * Get parent_id
     * @return string|null
     */
    public function getParentId();

    /**
     * Set parent_id
     * @param string $parentId
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setParentId($parentId);

    /**
     * Get code
     * @return string|null
     */
    public function getCode();

    /**
     * Set code
     * @param string $code
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setCode($code);

    /**
     * Get tt_id
     * @return string|null
     */
    public function getTtId();

    /**
     * Set tt_id
     * @param string $ttId
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setTtId($ttId);

    /**
     * Get name
     * @return string|null
     */
    public function getName();

    /**
     * Set name
     * @param string $name
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setName($name);

    /**
     * Get codename
     * @return string|null
     */
    public function getCodename();

    /**
     * Set codename
     * @param string $codename
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setCodename($codename);

    /**
     * Get type
     * @return string|null
     */
    public function getType();

    /**
     * Set type
     * @param string $type
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setType($type);

    /**
     * Get region_code
     * @return string|null
     */
    public function getRegionCode();

    /**
     * Set region_code
     * @param string $regionCode
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setRegionCode($regionCode);

    /**
     * Get province_code
     * @return string|null
     */
    public function getProvinceCode();

    /**
     * Set province_code
     * @param string $provinceCode
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setProvinceCode($provinceCode);

    /**
     * Get created_at
     * @return string|null
     */
    public function getCreatedAt();

    /**
     * Set created_at
     * @param string $createdAt
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setCreatedAt($createdAt);

    /**
     * Get updated_at
     * @return string|null
     */
    public function getUpdatedAt();

    /**
     * Set updated_at
     * @param string $updatedAt
     * @return \Sway\DoveExpressShipping\PickupLocation\Api\Data\PickupLocationInterface
     */
    public function setUpdatedAt($updatedAt);
}


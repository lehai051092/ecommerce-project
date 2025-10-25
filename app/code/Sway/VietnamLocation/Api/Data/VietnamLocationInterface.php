<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\VietnamLocation\Api\Data;

interface VietnamLocationInterface
{

    const VIETNAMLOCATION_ID = 'vietnamlocation_id';
    const PARENT_ID = 'parent_id';
    const NAME = 'name';
    const CODE = 'code';
    const CODENAME = 'codename';
    const TYPE = 'type';
    const REGION_CODE = 'region_code';
    const PROVINCE_CODE = 'province_code';
    const DISTRICT_CODE = 'district_code';
    const UPDATED_AT = 'updated_at';
    const CREATED_AT = 'created_at';
    const LOCATION_TYPE_REGION = 'regions';
    const LOCATION_TYPE_PROVINCE = 'province';
    const LOCATION_TYPE_DISTRICT = 'district';
    const LOCATION_TYPE_WARD = 'ward';

    /**
     * Get vietnamlocation_id
     * @return string|null
     */
    public function getVietnamlocationId();

    /**
     * Set vietnamlocation_id
     * @param string $vietnamlocationId
     * @return \Sway\VietnamLocation\VietnamLocation\Api\Data\VietnamLocationInterface
     */
    public function setVietnamlocationId($vietnamlocationId);

    /**
     * Get parent_id
     * @return string|null
     */
    public function getParentId();

    /**
     * Set parent_id
     * @param string $parentId
     * @return \Sway\VietnamLocation\VietnamLocation\Api\Data\VietnamLocationInterface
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
     * @return \Sway\VietnamLocation\VietnamLocation\Api\Data\VietnamLocationInterface
     */
    public function setCode($code);

    /**
     * Get name
     * @return string|null
     */
    public function getName();

    /**
     * Set name
     * @param string $name
     * @return \Sway\VietnamLocation\VietnamLocation\Api\Data\VietnamLocationInterface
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
     * @return \Sway\VietnamLocation\VietnamLocation\Api\Data\VietnamLocationInterface
     */
    public function setCodename($codename);

    /**
     * Get province_code
     * @return string|null
     */
    public function getProvinceCode();

    /**
     * Set province_code
     * @param string $provinceCode
     * @return \Sway\VietnamLocation\VietnamLocation\Api\Data\VietnamLocationInterface
     */
    public function setProvinceCode($provinceCode);

    /**
     * Get district_code
     * @return string|null
     */
    public function getDistrictCode();

    /**
     * Set district_code
     * @param string $districtCode
     * @return \Sway\VietnamLocation\VietnamLocation\Api\Data\VietnamLocationInterface
     */
    public function setDistrictCode($districtCode);

    /**
     * Get created_at
     * @return string|null
     */
    public function getCreatedAt();

    /**
     * Set created_at
     * @param string $createdAt
     * @return \Sway\VietnamLocation\VietnamLocation\Api\Data\VietnamLocationInterface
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
     * @return \Sway\VietnamLocation\VietnamLocation\Api\Data\VietnamLocationInterface
     */
    public function setUpdatedAt($updatedAt);
}


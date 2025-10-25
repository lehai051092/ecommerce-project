<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Api;

use Magento\Framework\Api\SearchCriteriaInterface;

interface PickupLocationRepositoryInterface
{

    /**
     * Save PickupLocation
     * @param \Sway\DoveExpressShipping\Api\Data\PickupLocationInterface $pickupLocation
     * @return \Sway\DoveExpressShipping\Api\Data\PickupLocationInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(
        \Sway\DoveExpressShipping\Api\Data\PickupLocationInterface $pickupLocation
    );

    /**
     * Retrieve PickupLocation
     * @param string $pickuplocationId
     * @return \Sway\DoveExpressShipping\Api\Data\PickupLocationInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($pickuplocationId);

    /**
     * Retrieve PickupLocation matching the specified criteria.
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Sway\DoveExpressShipping\Api\Data\PickupLocationSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    );

    /**
     * Delete PickupLocation
     * @param \Sway\DoveExpressShipping\Api\Data\PickupLocationInterface $pickupLocation
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(
        \Sway\DoveExpressShipping\Api\Data\PickupLocationInterface $pickupLocation
    );

    /**
     * Delete PickupLocation by ID
     * @param string $pickuplocationId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($pickuplocationId);
}


<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\VietnamLocation\Api;

use Magento\Framework\Api\SearchCriteriaInterface;

interface VietnamLocationRepositoryInterface
{

    /**
     * Save VietnamLocation
     * @param \Sway\VietnamLocation\Api\Data\VietnamLocationInterface $vietnamLocation
     * @return \Sway\VietnamLocation\Api\Data\VietnamLocationInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(
        \Sway\VietnamLocation\Api\Data\VietnamLocationInterface $vietnamLocation
    );

    /**
     * Retrieve VietnamLocation
     * @param string $vietnamlocationId
     * @return \Sway\VietnamLocation\Api\Data\VietnamLocationInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($vietnamlocationId);

    /**
     * Retrieve VietnamLocation matching the specified criteria.
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Sway\VietnamLocation\Api\Data\VietnamLocationSearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    );

    /**
     * Delete VietnamLocation
     * @param \Sway\VietnamLocation\Api\Data\VietnamLocationInterface $vietnamLocation
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(
        \Sway\VietnamLocation\Api\Data\VietnamLocationInterface $vietnamLocation
    );

    /**
     * Delete VietnamLocation by ID
     * @param string $vietnamlocationId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($vietnamlocationId);
}


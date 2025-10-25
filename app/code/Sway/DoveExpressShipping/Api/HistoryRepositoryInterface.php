<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Api;

use Magento\Framework\Api\SearchCriteriaInterface;

interface HistoryRepositoryInterface
{

    /**
     * Save History
     * @param \Sway\DoveExpressShipping\Api\Data\HistoryInterface $history
     * @return \Sway\DoveExpressShipping\Api\Data\HistoryInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(
        \Sway\DoveExpressShipping\Api\Data\HistoryInterface $history
    );

    /**
     * Retrieve History
     * @param string $historyId
     * @return \Sway\DoveExpressShipping\Api\Data\HistoryInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($historyId);

    /**
     * Retrieve History matching the specified criteria.
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Sway\DoveExpressShipping\Api\Data\HistorySearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    );

    /**
     * Delete History
     * @param \Sway\DoveExpressShipping\Api\Data\HistoryInterface $history
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(
        \Sway\DoveExpressShipping\Api\Data\HistoryInterface $history
    );

    /**
     * Delete History by ID
     * @param string $historyId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($historyId);
}

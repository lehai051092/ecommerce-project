<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\PageBuilder\Api;

use Magento\Framework\Api\SearchCriteriaInterface;

interface IPV4RepositoryInterface
{

    /**
     * Save IPV4
     * @param \Sway\PageBuilder\Api\Data\IPV4Interface $iPV4
     * @return \Sway\PageBuilder\Api\Data\IPV4Interface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function save(
        \Sway\PageBuilder\Api\Data\IPV4Interface $iPV4
    );

    /**
     * Retrieve IPV4
     * @param string $ipv4Id
     * @return \Sway\PageBuilder\Api\Data\IPV4Interface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function get($ipv4Id);

    /**
     * Retrieve IPV4 matching the specified criteria.
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Sway\PageBuilder\Api\Data\IPV4SearchResultsInterface
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
    );

    /**
     * Delete IPV4
     * @param \Sway\PageBuilder\Api\Data\IPV4Interface $iPV4
     * @return bool true on success
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function delete(
        \Sway\PageBuilder\Api\Data\IPV4Interface $iPV4
    );

    /**
     * Delete IPV4 by ID
     * @param string $ipv4Id
     * @return bool true on success
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function deleteById($ipv4Id);
}

<?php

namespace Sway\AdvancedReview\Api;

/**
 * @api
 */
interface UnsubscribeRepositoryInterface
{
    /**
     * Save
     *
     * @param \Sway\AdvancedReview\Api\Data\UnsubscribeInterface $unsubscribe
     * @return \Sway\AdvancedReview\Api\Data\UnsubscribeInterface
     */
    public function save(\Sway\AdvancedReview\Api\Data\UnsubscribeInterface $unsubscribe);

    /**
     * Get by id
     *
     * @param int $entityId
     * @return \Sway\AdvancedReview\Api\Data\UnsubscribeInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getById($entityId);

    /**
     * Delete
     *
     * @param \Sway\AdvancedReview\Api\Data\UnsubscribeInterface $unsubscribe
     * @return bool true on success
     * @throws \Magento\Framework\Exception\CouldNotDeleteException
     */
    public function delete(\Sway\AdvancedReview\Api\Data\UnsubscribeInterface $unsubscribe);

    /**
     * Delete by id
     *
     * @param int $entityId
     * @return bool true on success
     * @throws \Magento\Framework\Exception\CouldNotDeleteException
     */
    public function deleteById($entityId);

    /**
     * Lists
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Magento\Framework\Api\SearchResultsInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria);
}

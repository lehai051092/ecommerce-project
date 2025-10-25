<?php

namespace Sway\AdvancedReview\Api;

/**
 * @api
 */
interface CommentRepositoryInterface
{
    /**
     * Save
     *
     * @param \Sway\AdvancedReview\Api\Data\CommentInterface $comment
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function save(\Sway\AdvancedReview\Api\Data\CommentInterface $comment);

    /**
     * Get by id
     *
     * @param int $id
     *
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getById($id);

    /**
     * Delete
     *
     * @param \Sway\AdvancedReview\Api\Data\CommentInterface $comment
     *
     * @return bool true on success
     * @throws \Magento\Framework\Exception\CouldNotDeleteException
     */
    public function delete(\Sway\AdvancedReview\Api\Data\CommentInterface $comment);

    /**
     * Delete by id
     *
     * @param int $id
     *
     * @return bool true on success
     * @throws \Magento\Framework\Exception\CouldNotDeleteException
     */
    public function deleteById($id);

    /**
     * Lists
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     *
     * @return \Magento\Framework\Api\SearchResultsInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria);

    /**
     * @return \Sway\AdvancedReview\Api\Data\CommentInterface
     */
    public function getComment();

    /**
     * @param int $reviewId
     *
     * @return \Magento\Framework\Api\SearchResultsInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getListByReviewId($reviewId);
}

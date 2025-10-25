<?php

namespace Sway\AdvancedReview\Api;

/**
 * Interface ImagesRepositoryInterface
 * @api
 */
interface ImagesRepositoryInterface
{
    /**
     * @param \Sway\AdvancedReview\Api\Data\ImagesInterface $image
     * @return \Sway\AdvancedReview\Api\Data\ImagesInterface
     * @throws \Magento\Framework\Exception\CouldNotSaveException
     */
    public function save(\Sway\AdvancedReview\Api\Data\ImagesInterface $image);

    /**
     * @param int $imageId
     * @return \Sway\AdvancedReview\Api\Data\ImagesInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function get($imageId);

    /**
     * @param Data\ImagesInterface $image
     * @return mixed
     */
    public function delete(\Sway\AdvancedReview\Api\Data\ImagesInterface $image);

    /**
     * @param int $imageId
     * @return bool
     */
    public function deleteById($imageId);

    /**
     * Lists
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Magento\Framework\Api\SearchResultsInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria);

    /**
     * @param $reviewId
     * @return bool
     */
    public function deleteByReviewId($reviewId);

    /**
     * @return \Sway\AdvancedReview\Model\Images
     */
    public function getImageModel();

    /**
     * @return array
     */
    public function getImageKeys();
}

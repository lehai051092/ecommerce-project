<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Api;

interface RatingRepositoryInterface
{
    /**
     * Get Lists
     *
     * @param  \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \Sway\AdvancedReview\Api\Data\RatingSearchResultInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria);
}

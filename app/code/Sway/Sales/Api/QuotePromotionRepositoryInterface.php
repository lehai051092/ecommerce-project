<?php
declare(strict_types=1);

namespace Sway\Sales\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\SalesRule\Api\Data\RuleSearchResultInterface;

/**
 * Interface Sway\Sales\Api\QuotePromotionRepositoryInterface
 */
interface QuotePromotionRepositoryInterface
{
    /**
     * Retrieve sales rules that match te specified criteria.
     *
     * @param  SearchCriteriaInterface $searchCriteria
     * @param  string|int $customerId
     * @param  string|int $customerGroupId
     * @return RuleSearchResultInterface
     * @throws LocalizedException
     */
    public function getList(SearchCriteriaInterface $searchCriteria, $customerId, $customerGroupId);
}

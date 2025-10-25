<?php
declare(strict_types=1);

namespace Sway\Sales\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Sway\Sales\Api\Data\VoucherSearchResultInterface;

interface VoucherRepositoryInterface
{
    /**
     * Retrieve a voucher using the specified search criteria.
     *
     * @param  SearchCriteriaInterface $searchCriteria
     * @param  string|int $customerId
     * @param  string|int $customerGroupId
     * @return VoucherSearchResultInterface
     * @throws LocalizedException
     */
    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria, $customerId, $customerGroupId);

    /**
     * Get voucher by code
     *
     * @param string $voucherCode
     * @return \Sway\Sales\Api\Data\VoucherInterface
     * @throws NoSuchEntityException
     */
    public function get($voucherCode);
}

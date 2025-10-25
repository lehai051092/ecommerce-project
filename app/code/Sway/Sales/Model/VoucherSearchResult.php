<?php
declare(strict_types=1);

namespace Sway\Sales\Model;

use Magento\Framework\Api\SearchResults;
use Sway\Sales\Api\Data\VoucherSearchResultInterface;

/**
 * Service Data Object with Coupon search results.
 *
 * @phpcs:ignoreFile
 */
class VoucherSearchResult extends SearchResults implements VoucherSearchResultInterface
{
    /**
     * @inheritdoc
     */
    public function setItems(array $items = null)
    {
        return parent::setItems($items);
    }
}

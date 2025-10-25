<?php
declare(strict_types=1);

namespace Sway\Sales\Model;

use Magento\Framework\Api\SearchResults;
use Sway\Sales\Api\Data\CatalogPromotionSearchResultInterface;

/**
 * Service Data Object with Coupon search results.
 *
 * @phpcs:ignoreFile
 */
class CatalogPromotionSearchResult extends SearchResults implements CatalogPromotionSearchResultInterface
{
    /**
     * @inheritdoc
     */
    public function setItems(array $items = null)
    {
        return parent::setItems($items);
    }
}

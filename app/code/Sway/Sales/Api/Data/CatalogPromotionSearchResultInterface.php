<?php
declare(strict_types=1);

namespace Sway\Sales\Api\Data;

/**
 * Interface Sway\Sales\Api\Data\VoucherSearchResultInterface
 */
interface CatalogPromotionSearchResultInterface extends \Magento\Framework\Api\SearchResultsInterface
{
    /**
     * Get rules.
     *
     * @return \Magento\CatalogRule\Api\Data\RuleInterface[]
     */
    public function getItems();

    /**
     * Set rules .
     *
     * @param \Magento\CatalogRule\Api\Data\RuleInterface[] $items
     * @return $this
     */
    public function setItems(array $items = null);
}

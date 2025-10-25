<?php
declare(strict_types=1);

namespace Sway\Sales\Api\Data;

/**
 * Interface Sway\Sales\Api\Data\VoucherSearchResultInterface
 */
interface VoucherSearchResultInterface extends \Magento\Framework\Api\SearchResultsInterface
{
    /**
     * Get rules.
     *
     * @return \Sway\Sales\Api\Data\VoucherInterface[]
     */
    public function getItems();

    /**
     * Set rules .
     *
     * @param \Sway\Sales\Api\Data\VoucherInterface[] $items
     * @return $this
     */
    public function setItems(array $items = null);
}

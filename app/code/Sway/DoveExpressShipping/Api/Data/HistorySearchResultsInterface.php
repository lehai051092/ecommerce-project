<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Api\Data;

interface HistorySearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{

    /**
     * Get History list.
     * @return \Sway\DoveExpressShipping\Api\Data\HistoryInterface[]
     */
    public function getItems();

    /**
     * Set order_id list.
     * @param \Sway\DoveExpressShipping\Api\Data\HistoryInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}

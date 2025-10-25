<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\VietnamLocation\Api\Data;

interface VietnamLocationSearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{

    /**
     * Get VietnamLocation list.
     * @return \Sway\VietnamLocation\Api\Data\VietnamLocationInterface[]
     */
    public function getItems();

    /**
     * Set parent_id list.
     * @param \Sway\VietnamLocation\Api\Data\VietnamLocationInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}


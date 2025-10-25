<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\AdminActionLog\Api\Data;

interface LogSearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{

    /**
     * Get Log list.
     * @return \Sway\AdminActionLog\Api\Data\LogInterface[]
     */
    public function getItems();

    /**
     * Set name list.
     * @param \Sway\AdminActionLog\Api\Data\LogInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}


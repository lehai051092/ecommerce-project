<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Api\Data;

interface PickupLocationSearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{

    /**
     * Get PickupLocation list.
     * @return \Sway\DoveExpressShipping\Api\Data\PickupLocationInterface[]
     */
    public function getItems();

    /**
     * Set pickup_location_id list.
     * @param \Sway\DoveExpressShipping\Api\Data\PickupLocationInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}


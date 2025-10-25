<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\PageBuilder\Api\Data;

interface IPV4SearchResultsInterface extends \Magento\Framework\Api\SearchResultsInterface
{

    /**
     * Get IPV4 list.
     * @return \Sway\PageBuilder\Api\Data\IPV4Interface[]
     */
    public function getItems();

    /**
     * Set country_code list.
     * @param \Sway\PageBuilder\Api\Data\IPV4Interface[] $items
     * @return $this
     */
    public function setItems(array $items);
}

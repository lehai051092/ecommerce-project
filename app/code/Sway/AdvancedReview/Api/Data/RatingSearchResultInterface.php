<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Api\Data;

/**
 * Interface Sway\AdvancedReview\Api\Data\RatingSearchResultInterface
 */
interface RatingSearchResultInterface extends \Magento\Framework\Api\SearchResultsInterface
{
    /**
     * Get rating list
     *
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface[]
     */
    public function getItems();

    /**
     * Set rating list
     *
     * @param \Sway\AdvancedReview\Api\Data\RatingInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}

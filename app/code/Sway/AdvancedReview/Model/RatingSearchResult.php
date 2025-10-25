<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Model;

use Magento\Framework\Api\SearchResults;
use Sway\AdvancedReview\Api\Data\RatingSearchResultInterface;

/**
 * Class Sway\AdvancedReview\Model\RatingSearchResult
 */
class RatingSearchResult extends SearchResults implements RatingSearchResultInterface
{
    /**
     * @inheritdoc
     */
    public function setItems(array $items = null)
    {
        return parent::setItems($items);
    }
}

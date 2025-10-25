<?php

declare(strict_types=1);

namespace Sway\AdvancedReview\ViewModel\Summary;

use Magento\Catalog\Model\Product;
use Magento\Review\Model\ResourceModel\Review\Collection as ReviewCollection;

interface SummaryRendererInterface
{
    public function render(ReviewCollection $collection, Product $product, $displayIfNoReviews = false): string;
}

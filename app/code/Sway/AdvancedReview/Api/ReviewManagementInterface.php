<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Api;

use Magento\Framework\Api\Data\ImageContentInterface;
use Sway\AdvancedReview\Api\Data\ReviewInterface;

/**
 * Interface Sway\AdvancedReview\Api\ReviewManagementInterface
 */
interface ReviewManagementInterface
{
    /**
     * @param  ReviewInterface $review
     * @param  string|int $customerId
     * @param  ImageContentInterface[] $images
     * @return ReviewInterface
     */
    public function save(\Sway\AdvancedReview\Api\Data\ReviewInterface $review, $customerId, $images);

    /**
     * @param  string|int $customerId
     * @return array
     */
    public function listReviewed($customerId);
}

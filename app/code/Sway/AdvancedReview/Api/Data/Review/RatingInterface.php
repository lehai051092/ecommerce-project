<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Api\Data\Review;

/**
 * Interface Sway\AdvancedReview\Api\Data\Review\RatingInterface
 */
interface RatingInterface
{
    /**
     * @return string
     */
    public function getRatingId();

    /**
     * @param  string $value
     * @return \Sway\AdvancedReview\Api\Data\Review\RatingInterface
     */
    public function setRatingId($value);

    /**
     * @return string
     */
    public function getOptionId();

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\Review\RatingInterface
     */
    public function setOptionId($value);
}

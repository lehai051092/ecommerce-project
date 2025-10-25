<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Api\Data;

interface RatingOptionInterface
{
    const KEY_RATING_ID = 'rating_id';
    const KEY_CODE = 'code';
    const KEY_VALUE = 'value';
    const KEY_OPTION_ID = 'option_id';

    /**
     * @return string
     */
    public function getOptionId();

    /**
     * @param  string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingOptionInterface
     */
    public function setOptionId($value);

    /**
     * @return string
     */
    public function getRatingId();

    /**
     * @param  string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingOptionInterface
     */
    public function setRatingId($value);

    /**
     * @return string
     */
    public function getCode();

    /**
     * @param  string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingOptionInterface
     */
    public function setCode($value);

    /**
     * @return string
     */
    public function getValue();

    /**
     * @param  string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingOptionInterface
     */
    public function setValue($value);
}

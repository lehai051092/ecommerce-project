<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Api\Data;

interface RatingInterface
{
    const KEY_RATING_ID = 'rating_id';
    const KEY_RATING_CODE = 'rating_code';
    const KEY_IS_ACTIVE = 'is_active';
    const KEY_ENTITY_ID = 'entity_id';
    const KEY_ENTITY_CODE = 'entity_code';
    const KEY_POSITION = 'position';
    const KEY_RATING_OPTIONS = 'options';


    /**
     *
     * @return string
     */
    public function getRatingId();

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setRatingId($value);

    /**
     *
     * @return string
     */
    public function getRatingCode();

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setRatingCode($value);

    /**
     *
     * @return string
     */
    public function getIsActive();

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setIsActive($value);

    /**
     *
     * @return string
     */
    public function getEntityId();

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setEntityId($value);

    /**
     *
     * @return string
     */
    public function getEntityCode();

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setEntityCode($value);

    /**
     *
     * @return string
     */
    public function getPosition();

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setPosition($value);

    /**
     *
     * @return \Sway\AdvancedReview\Api\Data\RatingOptionInterface[]
     */
    public function getOptions();

    /**
     * @param \Sway\AdvancedReview\Api\Data\RatingOptionInterface[] $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setOptions($value);

}

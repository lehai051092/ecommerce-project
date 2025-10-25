<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Api\Data;

/**
 * Interface Sway\AdvancedReview\Api\Data\ReviewInterface
 */
interface ReviewInterface
{
    const ENTITY_KEY_TITLE = 'title';
    const ENTITY_KEY_STATUS_ID = 'status_id';
    const ENTITY_KEY_STATUS_LABEL = 'status_label';
    const ENTITY_KEY_DETAIL = 'detail';
    const ENTITY_KEY_NICKNAME = 'nickname';
    const ENTITY_KEY_RATING = 'ratings';
    const ENTITY_KEY_IMAGE_URL = 'image_url';
    const ENTITY_KEY_SMALL_IMAGE_URL = 'small_image_url';
    const ENTITY_KEY_IS_APPROVED = 'is_approved';

    /**
     * @return string|int
     */
    public function getId();

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setId($value);

    /**
     * @return bool
     */
    public function getIsApproved();

    /**
     * @param  bool $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setIsApproved($value);

    /**
     * @return string|int
     */
    public function getStatusId();

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setStatusId($value);

    /**
     * @return string|int
     */
    public function getStatusLabel();

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setStatusLabel($value);

    /**
     * @return string|int
     */
    public function getProductId();

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setProductId($value);

    /**
     * @return string
     */
    public function getTitle();

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setTitle($value);

    /**
     * @return string
     */
    public function getDetail();

    /**
     * @param  string $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setDetail($value);

    /**
     * @return string
     */
    public function getNickname();

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setNickname($value);

    /**
     * @return \Sway\AdvancedReview\Api\Data\Review\RatingInterface[]
     */
    public function getRatings();

    /**
     * @param \Sway\AdvancedReview\Api\Data\Review\RatingInterface[] $ratings
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setRatings($ratings);

    /**
     * @return string
     */
    public function getImageUrl();

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setImageUrl($value);

    /**
     * @return string
     */
    public function getSmallImageUrl();

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setSmallImageUrl($value);
}

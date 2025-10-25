<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Model;

class Review extends \Magento\Review\Model\Review implements \Sway\AdvancedReview\Api\Data\ReviewInterface
{
    /**
     * @return string|int
     */
    public function getStatusId()
    {
        return $this->getData(self::ENTITY_KEY_STATUS_ID);
    }

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setStatusId($value)
    {
        return $this->setData(self::ENTITY_KEY_STATUS_ID, $value);
    }

    /**
     * @return bool
     */
    public function getIsApproved()
    {
        return $this->isApproved();
    }

    /**
     * @param  bool $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setIsApproved($value)
    {
        return $this->setData(self::ENTITY_KEY_IS_APPROVED, $value);
    }

    /**
     * @return string|int
     */
    public function getStatusLabel()
    {
        return $this->getReviewStatuses()[$this->getStatusId()] ?? '';
    }

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setStatusLabel($value)
    {
        return $this->setData(self::ENTITY_KEY_STATUS_LABEL, $value);
    }

    /**
     * @return string|int
     */
    public function getProductId()
    {
        return $this->getData(self::ENTITY_PRODUCT_CODE);
    }

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setProductId($value)
    {
        return $this->setData(self::ENTITY_PRODUCT_CODE, $value);
    }

    /**
     * @return string
     */
    public function getTitle()
    {
        return $this->getData(self::ENTITY_KEY_TITLE);
    }

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setTitle($value)
    {
        return $this->setData(self::ENTITY_KEY_TITLE, $value);
    }

    /**
     * @return string
     */
    public function getDetail()
    {
        return $this->getData(self::ENTITY_KEY_DETAIL);
    }

    /**
     * @param  string $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setDetail($value)
    {
        return $this->setData(self::ENTITY_KEY_DETAIL, $value);
    }

    /**
     * @return string
     */
    public function getNickname()
    {
        return $this->getData(self::ENTITY_KEY_NICKNAME);
    }

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setNickname($value)
    {
        return $this->setData(self::ENTITY_KEY_NICKNAME, $value);
    }

    /**
     * @return \Sway\AdvancedReview\Api\Data\Review\RatingInterface
     */
    public function getRatings()
    {
        return $this->getData(self::ENTITY_KEY_RATING);
    }

    /**
     * @param \Sway\AdvancedReview\Api\Data\Review\RatingInterface $ratings
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setRatings($ratings)
    {
        return $this->setData(self::ENTITY_KEY_RATING, $ratings);
    }

    /**
     * @return string
     */
    public function getImageUrl()
    {
        return $this->getData(self::ENTITY_KEY_IMAGE_URL);
    }

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setImageUrl($value)
    {
        return $this->setData(self::ENTITY_KEY_IMAGE_URL, $value);
    }

    /**
     * @return string
     */
    public function getSmallImageUrl()
    {
        return $this->getData(self::ENTITY_KEY_SMALL_IMAGE_URL);
    }

    /**
     * @param  string|int $value
     * @return \Sway\AdvancedReview\Api\Data\ReviewInterface
     */
    public function setSmallImageUrl($value)
    {
        return $this->setData(self::ENTITY_KEY_SMALL_IMAGE_URL, $value);
    }

    public function getReviewStatuses()
    {
        return [
            \Magento\Review\Model\Review::STATUS_APPROVED => __('Approved'),
            \Magento\Review\Model\Review::STATUS_PENDING => __('Pending'),
            \Magento\Review\Model\Review::STATUS_NOT_APPROVED => __('Not Approved')
        ];
    }
}

<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Model;

use Sway\AdvancedReview\Api\Data\RatingInterface;

/**
 * Class Sway\AdvancedReview\Model\Rating
 */
class Rating extends \Magento\Review\Model\Rating implements RatingInterface
{
    /**
     * @return string
     */
    public function getRatingId()
    {
        return $this->getData(self::KEY_RATING_ID);
    }

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setRatingId($value)
    {
        return $this->setData(self::KEY_RATING_ID, $value);
    }

    /**
     * @return string
     */
    public function getRatingCode()
    {
        return $this->getData(self::KEY_RATING_CODE);
    }

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setRatingCode($value)
    {
        return $this->setData(self::KEY_RATING_CODE, $value);
    }

    /**
     * @return string
     */
    public function getIsActive()
    {
        return $this->getData(self::KEY_IS_ACTIVE);
    }

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setIsActive($value)
    {
        return $this->setData(self::KEY_IS_ACTIVE, $value);
    }

    /**
     * @return string
     */
    public function getEntityId()
    {
        return $this->getData(self::KEY_ENTITY_ID);
    }

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setEntityId($value)
    {
        return $this->setData(self::KEY_ENTITY_ID, $value);
    }

    /**
     * @return string
     */
    public function getEntityCode()
    {
        return $this->getData(self::KEY_ENTITY_CODE);
    }

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setEntityCode($value)
    {
        return $this->setData(self::KEY_ENTITY_CODE, $value);
    }

    /**
     * @return string
     */
    public function getPosition()
    {
        return $this->getData(self::KEY_POSITION);
    }

    /**
     * @param string $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setPosition($value)
    {
        return $this->setData(self::KEY_POSITION, $value);
    }

    /**
     * @return \Sway\AdvancedReview\Api\Data\RatingOptionInterface[]
     */
    public function getOptions()
    {
        return $this->getData(self::KEY_RATING_OPTIONS);
    }

    /**
     * @param \Sway\AdvancedReview\Api\Data\RatingOptionInterface[] $value
     * @return \Sway\AdvancedReview\Api\Data\RatingInterface
     */
    public function setOptions($value)
    {
        return $this->setData(self::KEY_RATING_OPTIONS, $value);
    }
}

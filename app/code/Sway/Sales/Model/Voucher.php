<?php
declare(strict_types=1);

namespace Sway\Sales\Model;

use Sway\Sales\Api\Data\VoucherInterface;

/**
 * Class Sway\Sales\Model\Voucher
 */
class Voucher extends \Magento\SalesRule\Model\Coupon implements \Sway\Sales\Api\Data\VoucherInterface
{
    /**
     * @return string
     */
    public function getName()
    {
        return $this->getData(self::RULE_NAME);
    }

    /**
     * @param  string $name
     * @return VoucherInterface
     */
    public function setName($name)
    {
        return $this->setData(self::RULE_NAME, $name);
    }

    /**
     * @return string
     */
    public function getDescription()
    {
        return $this->getData(self::RULE_DESCRIPTION);
    }

    /**
     * @param string $desc
     * @return VoucherInterface
     */
    public function setDescription($desc)
    {
        return $this->setData(self::RULE_DESCRIPTION, $desc);
    }

    /**
     * @return string
     */
    public function getFromDate()
    {
        return $this->getData(self::FROM_DATE);
    }

    /**
     * @param string $value
     * @return VoucherInterface
     */
    public function setFromDate($value)
    {
        return $this->setData(self::FROM_DATE, $value);
    }

    /**
     * @return string
     */
    public function getToDate()
    {
        return $this->getData(self::TO_DATE);
    }

    /**
     * @param string $value
     * @return VoucherInterface
     */
    public function setToDate($value)
    {
        return $this->setData(self::TO_DATE, $value);
    }

    /**
     * @return string
     */
    public function getIsActive()
    {
        return $this->getData(self::IS_ACTIVE);
    }

    /**
     * @param string $value
     * @return VoucherInterface
     */
    public function setIsActive($value)
    {
        return $this->setData(self::IS_ACTIVE, $value);
    }

    /**
     * @return string
     */
    public function getDiscountAmount()
    {
        return $this->getData(self::DISCOUNT_AMOUNT);
    }

    /**
     * @param string $value
     * @return VoucherInterface
     */
    public function setDiscountAmount($value)
    {
        return $this->setData(self::DISCOUNT_AMOUNT, $value);
    }

    /**
     * @return string
     */
    public function getDiscountType()
    {
        return $this->getData(self::DISCOUNT_TYPE);
    }

    /**
     * @param string $value
     * @return VoucherInterface
     */
    public function setDiscountType($value)
    {
        return $this->setData(self::DISCOUNT_TYPE, $value);
    }
}

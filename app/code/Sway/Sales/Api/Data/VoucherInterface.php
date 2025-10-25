<?php
declare(strict_types=1);

namespace Sway\Sales\Api\Data;

/**
 * Interface Sway\Sales\Api\Data\VoucherInterface
 */
interface VoucherInterface extends \Magento\SalesRule\Api\Data\CouponInterface
{
    const RULE_NAME = 'name';
    const RULE_DESCRIPTION = 'description';
    const FROM_DATE = 'from_date';
    const TO_DATE = 'to_date';
    const IS_ACTIVE = 'is_active';
    const DISCOUNT_AMOUNT = 'discount_amount';
    const DISCOUNT_TYPE = 'discount_type';

    /**
     * @return string
     */
    public function getName();

    /**
     * @param  string $name
     * @return VoucherInterface
     */
    public function setName($name);

    /**
     * @return string
     */
    public function getDescription();

    /**
     * @param string $desc
     * @return VoucherInterface
     */
    public function setDescription($desc);

    /**
     * @return string
     */
    public function getFromDate();

    /**
     * @param string $value
     * @return VoucherInterface
     */
    public function setFromDate($value);

    /**
     * @return string
     */
    public function getToDate();

    /**
     * @param string $value
     * @return VoucherInterface
     */
    public function setToDate($value);

    /**
     * @return string
     */
    public function getIsActive();

    /**
     * @param string $value
     * @return VoucherInterface
     */
    public function setIsActive($value);

    /**
     * @return string
     */
    public function getDiscountAmount();

    /**
     * @param string $value
     * @return VoucherInterface
     */
    public function setDiscountAmount($value);

    /**
     * @return string
     */
    public function getDiscountType();

    /**
     * @param string $value
     * @return VoucherInterface
     */
    public function setDiscountType($value);
}

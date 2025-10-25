<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Api\Data;

interface HistoryInterface
{

    const ORDER_ID = 'order_id';
    const MESSAGE = 'message';
    const C_BILL = 'c_bill';
    const HISTORY_ID = 'history_id';
    const UPDATE_AT = 'update_at';
    const C_TIENHANGVAT = 'c_tienhangvat';
    const CREATED_AT = 'created_at';
    const STATUS = 'status';

    /**
     * Get history_id
     * @return string|null
     */
    public function getHistoryId();

    /**
     * Set history_id
     * @param string $historyId
     * @return \Sway\DoveExpressShipping\History\Api\Data\HistoryInterface
     */
    public function setHistoryId($historyId);

    /**
     * Get order_id
     * @return string|null
     */
    public function getOrderId();

    /**
     * Set order_id
     * @param string $orderId
     * @return \Sway\DoveExpressShipping\History\Api\Data\HistoryInterface
     */
    public function setOrderId($orderId);

    /**
     * Get status
     * @return string|null
     */
    public function getStatus();

    /**
     * Set status
     * @param string $status
     * @return \Sway\DoveExpressShipping\History\Api\Data\HistoryInterface
     */
    public function setStatus($status);

    /**
     * Get c_bill
     * @return string|null
     */
    public function getCBill();

    /**
     * Set c_bill
     * @param string $cBill
     * @return \Sway\DoveExpressShipping\History\Api\Data\HistoryInterface
     */
    public function setCBill($cBill);

    /**
     * Get c_tienhangvat
     * @return string|null
     */
    public function getCTienhangvat();

    /**
     * Set c_tienhangvat
     * @param string $cTienhangvat
     * @return \Sway\DoveExpressShipping\History\Api\Data\HistoryInterface
     */
    public function setCTienhangvat($cTienhangvat);

    /**
     * Get message
     * @return string|null
     */
    public function getMessage();

    /**
     * Set message
     * @param string $message
     * @return \Sway\DoveExpressShipping\History\Api\Data\HistoryInterface
     */
    public function setMessage($message);

    /**
     * Get created_at
     * @return string|null
     */
    public function getCreatedAt();

    /**
     * Set created_at
     * @param string $createdAt
     * @return \Sway\DoveExpressShipping\History\Api\Data\HistoryInterface
     */
    public function setCreatedAt($createdAt);

    /**
     * Get update_at
     * @return string|null
     */
    public function getUpdateAt();

    /**
     * Set update_at
     * @param string $updateAt
     * @return \Sway\DoveExpressShipping\History\Api\Data\HistoryInterface
     */
    public function setUpdateAt($updateAt);
}

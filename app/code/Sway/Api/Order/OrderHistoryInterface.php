<?php

namespace Sway\Api\Order;

interface OrderHistoryInterface
{
    /**
     * @param int $customerId
     * @return mixed
     */
    public function getOrderCollectionByCustomerId($customerId);

    /**
     * @param int $orderId
     * @param int $customerId
     * @return bool
     */
    public function cancel($orderId,$customerId);

    /**
     * @param int $orderId
     * @param int $customerId
     * @return mixed
     */
    public function getOrderById($orderId,$customerId);

    /**
     * @param int $orderId
     * @param int $customerId
     * @return mixed
     */
    public function getListOrderOrigin($orderId,$customerId);



}

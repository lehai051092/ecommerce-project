<?php
declare(strict_types=1);

namespace Sway\Sales\Api;

interface RequestOrderActionInterface
{
    /**
     * @param int $orderId
     * @param int $customerId
     * @return mixed
     */
    public function refund($orderId,$customerId);

    /**
     * @param int $orderId
     * @param int $customerId
     * @return mixed
     */
    public function cancel($orderId,$customerId);

    /**
     * @param int $orderId
     * @param int $customerId
     * @return mixed
     */
    public function received($orderId,$customerId);
}

<?php
declare(strict_types=1);

namespace Sway\VNPAY\Api;

use Magento\Framework\App\Response\HttpInterface;
use Magento\Framework\Webapi\Rest\Response;

/**
 * Interface Sway\VNPAY\Api\OrderInterface
 */
interface OrderInterface
{
    /**
     * @return Response
     */
    public function getConfig();

    /**
     * @param  string $orderIds
     * @param  string|int $customerId
     * @return HttpInterface|Response
     */
    public function getPaymentLink(string $orderIds, $customerId);
}

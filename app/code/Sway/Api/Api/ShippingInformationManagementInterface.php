<?php

namespace Sway\Api\Api;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface ShippingInformationManagementInterface
{
    /**
     * POST api set shipping method
     * @param int $customerId
     * @return Json
     */
    public function addShippingMethod($customerId);
}

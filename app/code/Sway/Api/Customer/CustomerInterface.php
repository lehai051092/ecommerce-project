<?php


namespace Sway\Api\Customer;


use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface CustomerInterface
{
    /**
     * GET api delete customer
     * @param int $customerId
     * @return Json
     */
    public function deleteCustomer($customerId);

    /**
     * GET api get customer
     * @param int $customerId
     * @return Json
     */
    public function getById($customerId);
}

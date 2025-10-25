<?php

namespace Sway\Api\Cart;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface CartInterface
{
    /**
     * GET api customer get cart information
     * @param int $customerId
     * @return Json
     */
    public function getCartInformation($customerId);

    /**
     * POST api customer get shipping addresses for quote item
     * @param int $customerId
     * @return Json
     */
    public function getShippingAddressesForQuoteItem($customerId);

    /**
     * POST api get shipping methods with addressId in cart
     * @param int $customerId
     * @return Json
     */
    public function getShippingMethodsForQuoteItem($customerId);

    /**
     * POST api get coupons list by quote id
     * @param int $customerId
     * @return Json
     */
    public function getCouponsListByQuoteId($customerId);

    /**
     * POST api add to cart
     * @param int $customerId
     * @return Json
     */
    public function addToCart($customerId);

    /**
     * POST api customer update option item in cart
     * @param int $customerId
     * @return Json
     */
    public function updateOptionItem($customerId);

    /**
     * POST api customer update quantity product in cart
     * @param int $customerId
     * @return Json
     */
    public function changeQuantityCartItemByCustomer($customerId);

    /**
     * POST api customer delete cart item in cart
     * @param int $customerId
     * @return Json
     */
    public function deleteCartItemByCustomer($customerId);
}

<?php


namespace Sway\Api\Seller;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface SellerInterface
{
    /**
     * GET api get all seller
     * @return Json
     */
    public function getAll();

    /**
     * GET api get seller by id
     * @param int $seller_id
     * @return Json
     */
    public function getById($seller_id);

    /**
     * GET api get follower by id
     * @param int $customerId
     * @return Json
     */
    public function getFollowerById($customerId);
}

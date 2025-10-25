<?php


namespace Sway\Api\Product;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface ProductInterface
{
    /**
     * GET api get categories by product id
     * @param int $product_id
     * @return Json
     */
    public function getCategoriesByProductId($product_id);

    /**
     * GET api get all products
     * @return Json
     */
    public function getAll();

}

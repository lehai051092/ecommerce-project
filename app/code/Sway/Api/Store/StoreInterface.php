<?php

namespace Sway\Api\Store;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface StoreInterface
{
    /**
     * GET api get store by id
     * @param int $store_id
     * @return Json
     */
    public function getById($store_id);

    /**
     * GET api get categories by store id
     * @param int $store_id
     * @return Json
     */
    public function getCategoriesByStoreId($store_id);

    /**
     * GET api get products by seller id
     * @param int $seller_id
     * @return Json
     */
    public function getProductBySellerId($seller_id);

    /**
     * GET api get report of store
     * @param int seller_id
     * @return Json
     */
    public function getStoreReports($seller_id);
}

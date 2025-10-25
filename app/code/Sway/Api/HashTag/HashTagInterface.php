<?php


namespace Sway\Api\HashTag;


use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface HashTagInterface
{
    /**
     * GET api hashtag
     * @return Json
     */
    public function getAll();

    /**
     * GET api product by id
     * @param int $id
     * @return Json
     */
    public function getProductById($id);
}

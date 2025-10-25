<?php

namespace Sway\Api\Category;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface CategoryInterface
{
    /**
     * GET api list all categories
     * @return Json
     */
    public function listAll();
}

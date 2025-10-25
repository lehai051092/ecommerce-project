<?php

namespace Sway\Api\Review;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface ReviewInterface
{
    /**
     * api post review save
     * @return Json
     */
    public function save();
}

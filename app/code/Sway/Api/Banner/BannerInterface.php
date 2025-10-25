<?php

namespace Sway\Api\Banner;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface BannerInterface
{
    /**
     * GET api banners
     * @return Json
     */

    public function getData();
}

<?php

namespace Sway\Api\Api;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface ConfigInterface
{
    /**
     * GET Get homepage config
     * 
     * @return Json
     */
    public function getHomepageConfig();
}

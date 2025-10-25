<?php

namespace Sway\Api\Api;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface ReportInterface
{

    /**
     * POST api report Gov
     * @return Json
     */
    public function execute();

}

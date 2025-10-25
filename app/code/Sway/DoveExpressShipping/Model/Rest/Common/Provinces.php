<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Rest\Common;

use Sway\DoveExpressShipping\Model\Rest\Rest;

class Provinces extends Rest
{
    /**
     * @var string
     */
    protected string $apiEndpoint = '/gettinhthanh';

    /**
     * @return array
     */
    public function getProvincData()
    {
        return $this->getDataWithoutPostData();
    }
}

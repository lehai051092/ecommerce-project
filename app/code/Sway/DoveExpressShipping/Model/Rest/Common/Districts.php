<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Rest\Common;

use Sway\DoveExpressShipping\Model\Rest\Rest;

class Districts extends Rest
{
    /**
     * @var string
     */
    protected string $apiEndpoint = '/getquanhuyen';

    /**
     * @return array
     */
    public function getDistrictsData()
    {
        return $this->getDataWithoutPostData();
    }
}

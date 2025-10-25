<?php

namespace Sway\Api\Search;

use Magento\Framework\Webapi\Rest\Response\Renderer\Json;

interface SearchInterface
{
    /**
     * api get search product guest
     * @return mixed
     */
    public function search();

    /**
     * @param int $customerId
     * @return mixed
     */
    public function searchAdvanced(int $customerId);
}

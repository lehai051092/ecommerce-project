<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Rest\Common;

use Sway\DoveExpressShipping\Model\Rest\Rest;

class BillEdit extends Rest
{
    /**
     * @param array $postData
     * @return mixed|null
     */
    public function execute(array $postData)
    {
        if (!$this->doveExpressConfig->isActive() || !$this->doveExpressConfig->getEditBillConfig()->isActive()) {
            return null;
        }

        $billData = $this->sendPostRequest($postData, $this->doveExpressConfig->getEditBillConfig()->getApiEndpoint());

        if ($billData['success']) {
            return $billData['body'];
        }

        return null;
    }
}

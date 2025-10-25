<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Rest\Common;

use Sway\DoveExpressShipping\Model\Rest\Rest;

class BillTracking extends Rest
{
    /**
     * @param $cBill
     * @return mixed|null
     */
    public function execute($cBill)
    {
        if (!$this->doveExpressConfig->isActive() || !$this->doveExpressConfig->getTrackingBillConfig()->isActive()) {
            return null;
        }

        $billData = $this->sendPostRequest(['C_BILL' => $cBill], $this->doveExpressConfig->getTrackingBillConfig()->getApiEndpoint());
        if ($billData['success']) {
            return $billData['body'];
        }

        return null;
    }
}

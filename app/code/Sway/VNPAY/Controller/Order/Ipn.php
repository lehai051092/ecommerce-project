<?php
declare(strict_types=1);

namespace Sway\VNPAY\Controller\Order;

/**
 * Class Sway\VNPAY\Controller\Order\Ipn
 */
class Ipn extends \Sway\VNPAY\Controller\Order
{
    /**
     * Order success action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $returnData = [];
        $this->logger->info(__METHOD__);
        try {
            $this->logger->info('Receive Data Via IPN Url');
            $this->logger->info(sprintf('Data: %s', json_encode($this->request->getParams())));
            $returnData = $this->checkout->processIpnRequest($this->request);
        } catch (\Exception $e) {
            $returnData['RspCode'] = '99';
            $returnData['Message'] = 'Unknow error';
            $this->logger->critical($e);
        }

        return $this->jsonFac->setData($returnData);
    }

}

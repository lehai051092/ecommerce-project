<?php
declare(strict_types=1);

namespace Sway\VietQR\Block\Checkout\Onepage;

use Exception;
use Magento\Checkout\Model\Session;
use Magento\Framework\App\Http\Context as HttpContext;
use Magento\Framework\View\Element\Template\Context;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Config;
use Mirasvit\Rewards\Helper\Data;
use Mirasvit\Rewards\Helper\Purchase;
use Sway\VietQR\Model\Rest\VietQRApi;

class Success extends \Sway\SplitOrder\Block\Checkout\Success
{
    /**
     * @var VietQRApi
     */
    protected $vietQRApi;

    /**
     * @param Order $order
     * @param Data $rewardsData
     * @param Purchase $rewardsPurchase
     * @param Context $context
     * @param Session $checkoutSession
     * @param Config $orderConfig
     * @param HttpContext $httpContext
     * @param VietQRApi $vietQRApi
     * @param array $data
     */
    public function __construct(
        Order $order,
        Data $rewardsData,
        Purchase $rewardsPurchase,
        Context $context,
        Session $checkoutSession,
        Config $orderConfig,
        HttpContext $httpContext,
        VietQRApi $vietQRApi,
        array $data = []
    ) {
        parent::__construct(
            $order,
            $rewardsData,
            $rewardsPurchase,
            $context,
            $checkoutSession,
            $orderConfig,
            $httpContext,
            $data
        );
        $this->vietQRApi = $vietQRApi;
    }

    /**
     * @return string
     * @throws Exception
     */
    public function getQrDataUrl()
    {
        $orderIds = $this->checkoutSession->getOrderIds();
        $addInfo = 'SW ';
        $amount = 0;

        foreach ($orderIds as $orderId) {
            $order = $this->order->loadByIncrementId($orderId);
            $addInfo .= $order->getId() .' ';
            if ($order->getData('use_prepayment_deposit')) {
                $amount += $order->getData('total_deposit_amount');
            } else {
                $amount += $order->getGrandTotal();
            }
        }
        $addInfo.="END";

        $requestBody['amount'] = $amount;
        $requestBody['addInfo'] = $addInfo;
        $response = $this->vietQRApi->handleGenerateQRCode($requestBody);
        return (isset($response)) ? $response : null;
    }

    /**
     * @return bool
     */
    public function isVietQRPayment()
    {
        $orderIds = $this->checkoutSession->getOrderIds();
        foreach ($orderIds as $orderId) {
            $order = $this->order->loadByIncrementId($orderId);
            return $order->getPayment()->getMethod() === 'vietqr';
        }

        return false;
    }
}

<?php

namespace Sway\SplitOrder\Block\Checkout;

use Magento\Checkout\Model\Session;
use Magento\Framework\App\Http\Context as HttpContext;
use Magento\Framework\View\Element\Template\Context;
use Magento\Sales\Model\Order\Config;

/**
 * Class Success
 * Overriding Magento One page success
 */
class Success extends \Magento\Checkout\Block\Onepage\Success
{
    /**
     * @var Session
     */
    protected $checkoutSession;

    protected $order;

    protected $rewardData;

    protected $rewardsPurchase;

    /**
     * @param Context $context
     * @param Session $checkoutSession
     * @param Config $orderConfig
     * @param HttpContext $httpContext
     * @param array $data
     */
    public function __construct(
        \Magento\Sales\Model\Order $order,
        \Mirasvit\Rewards\Helper\Data $rewardsData,
        \Mirasvit\Rewards\Helper\Purchase $rewardsPurchase,
        Context $context,
        Session $checkoutSession,
        Config $orderConfig,
        HttpContext $httpContext,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $checkoutSession,
            $orderConfig,
            $httpContext,
            $data
        );
        $this->checkoutSession = $checkoutSession;
        $this->order = $order;
        $this->rewardsData = $rewardsData;
        $this->rewardsPurchase = $rewardsPurchase;
    }

    /**
     * @return bool|array
     */
    public function getOrderArray()
    {
        $splitOrders = $this->checkoutSession->getOrderIds();
        $this->checkoutSession->unsOrderIds();

        if (empty($splitOrders) || count($splitOrders) <= 1) {
            return false;
        }
        return $splitOrders;
    }

    public function getPointMessagess($orders)
    {
        if (!$orders || !count($orders)) {
            return;
        }

        $totalSpendPoints = 0;
        $totalEarnedPoints = 0;

        foreach ($orders as $orderId) {
            $order = $this->order->loadByIncrementId($orderId);
            $purchase = $this->rewardsPurchase->getByOrder($order);
            $totalSpendPoints += $purchase->getPointsNumber();
            $totalEarnedPoints += $purchase->getEarnPoints();
        }

        if ($totalEarnedPoints && $totalSpendPoints) {
            return __('Bạn sẽ nhận %1 và đã sử dụng %2.',
                $this->rewardsData->formatPoints($totalEarnedPoints),
                $this->rewardsData->formatPoints($totalSpendPoints));
        } elseif ($totalSpendPoints) {
            return __('Bạn đã sử dụng %1.',
                $this->rewardsData->formatPoints($totalSpendPoints));
        } elseif ($totalEarnedPoints) {
            return __('Bạn sẽ nhận %1.',
                $this->rewardsData->formatPoints($totalEarnedPoints));
        }

        return '';
    }
}

<?php
declare(strict_types=1);

namespace Sway\Reward\Observer;

use Magento\Framework\Event\Observer;
use Mirasvit\Rewards\Api\RewardsInterface;
use Mirasvit\Rewards\Helper\Purchase;

/**
 * Class Sway\Reward\Observer\SplitSpendPointToChildOrder
 */
class SplitSpendPointToChildOrder implements \Magento\Framework\Event\ObserverInterface
{
    /**
     * @var \Mirasvit\Rewards\Helper\Purchase
     */
    private $purchase;

    /**
     * @var \Mirasvit\Rewards\Api\RewardsInterface
     */
    private $rewards;

    /**
     * @param Purchase $purchase
     * @param RewardsInterface $rewards
     */
    public function __construct(
        \Mirasvit\Rewards\Helper\Purchase      $purchase,
        \Mirasvit\Rewards\Api\RewardsInterface $rewards
    )
    {
        $this->purchase = $purchase;
        $this->rewards = $rewards;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
         /** @var \Magento\Quote\Model\Quote $currentQuote */
        $currentQuote = $observer->getEvent()->getQuote();
        /** @var \Magento\Sales\Model\Order\ $order */
        $order = $observer->getEvent()->getOrder();
        $totalPointsHasSpend =  $observer->getEvent()->getPointHasSpend();
        $purchase = $this->purchase->getByQuote($currentQuote->getId());
        $totalSpendPoints = ($purchase && $purchase->getSpendPoints() > 0) ? $purchase->getSpendPoints() : 0;
        if ($totalSpendPoints && $order->getSubtotal() && $currentQuote->getSubtotal()) {
            $percent = (float)$order->getSubtotal() / (float)$currentQuote->getSubtotal();
            $spendPointsForChildOrder = $totalSpendPoints * $percent;
            $spendPointsForChildOrder = round($spendPointsForChildOrder, 0);
            if ($totalSpendPoints - $totalPointsHasSpend < $spendPointsForChildOrder) {
                $spendPointsForChildOrderApply = $totalSpendPoints - $totalPointsHasSpend;
            } else {
                $spendPointsForChildOrderApply = $spendPointsForChildOrder;
            }
            $this->rewards->apply($order->getQuoteId(), $spendPointsForChildOrderApply);
        }
    }
}

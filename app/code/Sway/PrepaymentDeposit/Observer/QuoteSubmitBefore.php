<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Api\Data\OrderInterface;
use Sway\PrepaymentDeposit\Helper\Data;

/**
 * Class Sway\PrepaymentDeposit\Observer\QuoteSubmitSuccess
 */
class QuoteSubmitBefore implements ObserverInterface
{
    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        /** @var \Magento\Sales\Model\Order $order */
        $order = $observer->getEvent()->getOrder();
        /** @var \Magento\Quote\Model\Quote $quote */
        $quote = $observer->getEvent()->getQuote();

        $order->setData(Data::USE_PREPAYMENT_DEPOSIT, $quote->getData(Data::USE_PREPAYMENT_DEPOSIT));
        $order->setData(Data::TOTAL_DEPOSIT_AMOUNT, $quote->getData(Data::TOTAL_DEPOSIT_AMOUNT));
//        $order->setData(OrderInterface::TOTAL_PAID, $quote->getData(Data::TOTAL_DEPOSIT_AMOUNT));
    }
}

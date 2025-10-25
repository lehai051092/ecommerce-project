<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Sway\PrepaymentDeposit\Helper\Data;

/**
 * Class Sway\PrepaymentDeposit\Observer\ChildQuoteSaveBefore
 */
class ChildQuoteSaveBefore implements ObserverInterface
{
    /**
     * @param  Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        $quote = $observer->getEvent()->getQuote();
        $childQuote = $observer->getEvent()->getChildQuote();

        $childQuote->setData(Data::USE_PREPAYMENT_DEPOSIT, $quote->getUsePrepaymentDeposit());
    }
}

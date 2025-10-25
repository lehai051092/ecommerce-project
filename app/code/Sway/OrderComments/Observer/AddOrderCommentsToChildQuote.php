<?php
declare(strict_types=1);

namespace Sway\OrderComments\Observer;

/**
 * Class Sway\OrderComments\Observer\AddOrderCommentsToChildQuote
 */
class AddOrderCommentsToChildQuote implements \Magento\Framework\Event\ObserverInterface
{
    /**
     * @param \Magento\Framework\Event\Observer $observer
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $quote = $observer->getEvent()->getQuote();
        $childQuote = $observer->getEvent()->getChildQuote();
        $comments = '';
        if ($quote->getSwayOrderComments()) {
            $comments = trim($quote->getSwayOrderComments());
        }
        $childQuote->setSwayOrderComments($comments);
    }
}

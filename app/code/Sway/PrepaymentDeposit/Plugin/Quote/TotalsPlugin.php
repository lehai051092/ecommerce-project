<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Plugin\Quote;

use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\Cart\CartTotalRepository;
use Sway\PrepaymentDeposit\Model\DepositCalculator;

/**
 * Class Sway\PrepaymentDeposit\Plugin\Quote\TotalsPlugin
 */
class TotalsPlugin
{
    /**
     * @var \Sway\PrepaymentDeposit\Model\DepositCalculator
     */
    private $depositCalculator;

    /**
     * @var CartRepositoryInterface
     */
    private $cartRepository;

    /**
     * @param CartRepositoryInterface $cartRepository
     * @param DepositCalculator $depositCalculator
     */
    public function __construct(
        \Magento\Quote\Api\CartRepositoryInterface $cartRepository,
        \Sway\PrepaymentDeposit\Model\DepositCalculator $depositCalculator
    ) {
        $this->cartRepository = $cartRepository;
        $this->depositCalculator = $depositCalculator;
    }

    /**
     * @param CartTotalRepository $subject
     * @param \Magento\Quote\Model\Cart\Totals $result
     * @param  $cartId
     * @return \Magento\Quote\Model\Cart\Totals
     * @throws NoSuchEntityException
     */
    public function afterGet(
        CartTotalRepository $subject,
        $result,
        $cartId
    ) {
        $quote = $this->cartRepository->getActive($cartId);
        $depositAmount = $this->depositCalculator->calculate($quote);
        $extensionAttributes = $result->getExtensionAttributes();
        $extensionAttributes->setDepositAmount($depositAmount);
        $extensionAttributes->setUsePrepaymentDeposit($quote->getData('use_prepayment_deposit'));
        $result->setExtensionAttributes($extensionAttributes);

        return $result;
    }
}

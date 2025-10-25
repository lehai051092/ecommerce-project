<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Model\Total\Quote;

use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Sway\PrepaymentDeposit\Model\DepositCalculator;

/**
 * Class Sway\PrepaymentDeposit\Model\Total\Quote\PrepaymentDeposit
 */
class PrepaymentDeposit extends \Magento\Quote\Model\Quote\Address\Total\AbstractTotal
{
    const COLLECTOR_TYPE_CODE = 'prepayment_deposit';

    const AMOUNT_PAY_LATE = 'amount_pay_late';

    /**
     * @var \Magento\Framework\Pricing\PriceCurrencyInterface
     */
    protected $_priceCurrency;

    /**
     * @var \Sway\PrepaymentDeposit\Model\DepositCalculator
     */
    private $depositCalculator;

    /**
     * @var int|string
     */
    private $basePrepaymentDepositAmount;

    /**
     * @var CartRepositoryInterface
     */
    private $cartRepository;

    /**
     * Custom constructor.
     * @param CartRepositoryInterface $cartRepository
     * @param PriceCurrencyInterface $priceCurrency
     * @param DepositCalculator $depositCalculator
     */
    public function __construct(
        \Magento\Quote\Api\CartRepositoryInterface $cartRepository,
        \Magento\Framework\Pricing\PriceCurrencyInterface $priceCurrency,
        \Sway\PrepaymentDeposit\Model\DepositCalculator $depositCalculator
    ) {
        $this->setCode(self::COLLECTOR_TYPE_CODE);
        $this->cartRepository = $cartRepository;
        $this->_priceCurrency = $priceCurrency;
        $this->depositCalculator = $depositCalculator;
    }

    /**
     * @param \Magento\Quote\Model\Quote $quote
     * @param \Magento\Quote\Api\Data\ShippingAssignmentInterface $shippingAssignment
     * @param \Magento\Quote\Model\Quote\Address\Total $total
     * @return $this|bool
     * @throws NoSuchEntityException
     */
    public function collect(
        \Magento\Quote\Model\Quote $quote,
        \Magento\Quote\Api\Data\ShippingAssignmentInterface $shippingAssignment,
        \Magento\Quote\Model\Quote\Address\Total $total
    ) {
        parent::collect($quote, $shippingAssignment, $total);
        $this->basePrepaymentDepositAmount = $this->depositCalculator->calculate($quote);
        return $this;
    }

    /**
     * @param \Magento\Quote\Model\Quote $quote
     * @param \Magento\Quote\Model\Quote\Address\Total $total
     * @return array
     */
    public function fetch(\Magento\Quote\Model\Quote $quote, \Magento\Quote\Model\Quote\Address\Total $total)
    {
        if ($quote->getIsVirtual()) {
            $address = $quote->getBillingAddress();
        } else {
            $address = $quote->getShippingAddress();
        }
        if (!$this->basePrepaymentDepositAmount || $quote->getData('use_prepayment_deposit')) {
            return [];
        }

        $prepaymentDepositAmount = [
            'code' => self::COLLECTOR_TYPE_CODE,
            'title' => $this->getLabel(),
            'value' => $this->basePrepaymentDepositAmount
        ];
        $address->addTotal([
            'code' => self::AMOUNT_PAY_LATE,
            'title' => __('Amount Pay Late'),
            'value' => $quote->getGrandTotal() - $this->basePrepaymentDepositAmount ?: 0
        ]);
        $address->addTotal($prepaymentDepositAmount);
        return $prepaymentDepositAmount;
    }
    /**
     * get label
     * @return string
     */
    public function getLabel()
    {
        return __('Prepayment deposit amount');
    }
}

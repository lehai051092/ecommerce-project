<?php
declare(strict_types=1);

namespace Sway\PrepaymentDeposit\Model;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Api\CartRepositoryInterface;
use Sway\PrepaymentDeposit\Helper\Data;

/**
 * Class Sway\PrepaymentDeposit\Model\DepositCalculator
 */
class DepositCalculator
{
    const DEPOSIT_TYPE = 'deposit_type';
    const DEPOSIT_AMOUNT = 'deposit_amount';

    /**
     * @var CartRepositoryInterface
     */
    private $cartRepository;

    /**
     * @var \Magento\Catalog\Api\ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var Data
     */
    private $helper;

    /**
     * @param CartRepositoryInterface $cartRepository
     * @param ProductRepositoryInterface $productRepository
     * @param Data $helper
     */
    public function __construct(
        CartRepositoryInterface                         $cartRepository,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Sway\PrepaymentDeposit\Helper\Data             $helper
    ) {
        $this->cartRepository = $cartRepository;
        $this->productRepository = $productRepository;
        $this->helper = $helper;
    }

    /**
     * @param  \Magento\Quote\Model\Quote $quote
     * @return string|int
     * @throws NoSuchEntityException
     */
    public function calculate($quote, $saveFlag = true)
    {
        if (!$quote->getData('deposit_calculated')) {
            $quoteTotalDeposit = 0;
            /** @var \Magento\Quote\Model\Quote\Item $item */
            foreach ($quote->getAllVisibleItems() as $item) {
                $itemPrice = $item->getPrice();
                $itemTotalPrice = $item->getRowTotal();
                $itemQty = $item->getQty();

                $productId = $item->getProduct()->getId();
                $product = $this->productRepository->getById($productId);
                $depositType = (int)$product->getData(self::DEPOSIT_TYPE);
                $productDepositValue = 0;
                $itemDepositValue = 0;
                if ($depositType === Data::DEPOSIT_TYPE_FIXED) {
                    $productDepositValue = (float)$product->getData(self::DEPOSIT_AMOUNT);
                }
                if ($depositType === Data::DEPOSIT_TYPE_PERCENT) {
                    $percentValue = (float)$product->getData(self::DEPOSIT_AMOUNT);
                    $percentValue = min ($percentValue, 100) / 100;
                    $productDepositValue = (float)$itemPrice * $percentValue;
                }

                if ($this->helper->isDepositBaseOnQty()) {
                    $itemDepositValue = $productDepositValue * (float)$itemQty;
                }
                $itemDepositValue = min($itemTotalPrice, $itemDepositValue);

                $quoteTotalDeposit += $itemDepositValue;
                $item->setData('deposit_amount', $itemDepositValue);
                if ($item->getId() && $saveFlag) {
                    $item->save();
                }

            }
            $quoteTotalDeposit = $quoteTotalDeposit < $quote->getSubtotal() ? $quoteTotalDeposit : 0;
            if (!$quoteTotalDeposit) {
                $quote->setData(Data::USE_PREPAYMENT_DEPOSIT, 0);
            }
            $quote->setData(Data::TOTAL_DEPOSIT_AMOUNT, $quoteTotalDeposit);
            if ($quote->getId() && $saveFlag) {
                $quote->save();
            }
        }

        return $quote->getData(Data::TOTAL_DEPOSIT_AMOUNT);
    }
}

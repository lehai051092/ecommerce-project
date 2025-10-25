<?php

namespace Sway\OrderComments\Plugin\Checkout;

use Magento\Checkout\Api\PaymentInformationManagementInterface;
use Magento\Quote\Api\Data\PaymentInterface;
use Magento\Quote\Api\CartRepositoryInterface;

class PaymentInformationManagementPlugin
{
    /**
     * @var CartRepositoryInterface
     */
    private $quoteRepository;

    /**
     * Constructor
     *
     * @param CartRepositoryInterface $quoteRepository
     */
    public function __construct(
        CartRepositoryInterface $quoteRepository
    ) {
        $this->quoteRepository = $quoteRepository;
    }

    /**
     * Save payment information in the quote
     *
     * @param PaymentInformationManagementInterface $subject
     * @param int $cartId
     * @param PaymentInterface $paymentMethod
     * @return void
     */
    public function beforeSavePaymentInformationAndPlaceOrder(
        PaymentInformationManagementInterface $subject,
                                              $cartId,
                                              $paymentMethod
    ) {
        $quote = $this->quoteRepository->getActive($cartId);


        if ($extensionAttributes = $paymentMethod->getExtensionAttributes()) {
            $quote->setData('comments', $extensionAttributes->getComments());
        }

        $this->quoteRepository->save($quote);
    }
}

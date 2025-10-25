<?php

namespace Sway\OrderComments\Plugin\Model\Checkout;

use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Class Sway\OrderComments\Plugin\Model\Checkout\PaymentInformationManagement
 */
class PaymentInformationManagement
{
    /**
     * @var \Magento\Quote\Model\QuoteRepository
     */
    protected $quoteRepository;

    /**
     * @param \Magento\Quote\Model\QuoteRepository $quoteRepository
     */
    public function __construct(
        \Magento\Quote\Model\QuoteRepository $quoteRepository
    ) {
        $this->quoteRepository = $quoteRepository;
    }

    /**
     * @param \Magento\Checkout\Model\PaymentInformationManagement $subject
     * @param $cartId
     * @param \Magento\Quote\Api\Data\PaymentInterface $paymentMethod
     * @throws NoSuchEntityException
     */
    public function beforeSavePaymentInformation(
        \Magento\Checkout\Model\PaymentInformationManagement $subject,
        $cartId,
        \Magento\Quote\Api\Data\PaymentInterface $paymentMethod
    ) {
        $commentsExtensionAttributes = $paymentMethod->getExtensionAttributes();
        $comments = '';
        if ($commentsExtensionAttributes && $commentsExtensionAttributes->getComments() ) {
            $comments = trim($commentsExtensionAttributes->getComments());
        }
        $quote = $this->quoteRepository->getActive($cartId);
        $quote->setSwayOrderComments($comments);
    }
}

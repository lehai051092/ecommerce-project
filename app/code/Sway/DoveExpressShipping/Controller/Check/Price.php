<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Controller\Check;

use Magento\Checkout\Model\Session;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Psr\Log\LoggerInterface;
use Sway\DoveExpressShipping\Model\Rest\Common\CustomerBasedPricingHandler;

class Price extends Action implements HttpPostActionInterface
{
    /**
     * @var JsonFactory
     */
    protected $jsonFactory;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var Session
     */
    protected $checkoutSession;

    /**
     * @var CustomerBasedPricingHandler
     */
    protected $customerBasedPricingHandler;

    /**
     * Price constructor.
     * @param Context $context
     * @param JsonFactory $jsonFactory
     * @param LoggerInterface $logger
     * @param Session $checkoutSession
     * @param CustomerBasedPricingHandler $customerBasedPricingHandler
     */
    public function __construct(
        Context $context,
        JsonFactory $jsonFactory,
        LoggerInterface $logger,
        Session $checkoutSession,
        CustomerBasedPricingHandler $customerBasedPricingHandler
    ) {
        parent::__construct($context);
        $this->jsonFactory = $jsonFactory;
        $this->logger = $logger;
        $this->checkoutSession = $checkoutSession;
        $this->customerBasedPricingHandler = $customerBasedPricingHandler;
    }

    /**
     * @return ResponseInterface|Json|ResultInterface
     */
    public function execute()
    {
        $result = $this->jsonFactory->create();
        $response = ['message' => 'Xử Lý Dữ liệu Dove Price Done!'];

        try {
            /** @var \Magento\Quote\Model\Quote $quote */
            $quote = $this->checkoutSession->getQuote();
            $quoteItemId = $this->_request->getPost('quoteItemId');
            $selectedShippingAddressId = $this->_request->getPost('selectedShippingAddressId');
            $swayDoveExpressPickupStore = $this->_request->getPost('swayDoveExpressPickupStore');
            $rates = $this->_request->getPost('rates');
            $newQty = $this->_request->getPost('newQty');
            $quoteItem = $quote->getItemById($quoteItemId);

            if (!$quoteItem || $quoteItem->getIsVirtual()) {
                throw new NoSuchEntityException(__('Invalid Quote Item id %1', $quoteItemId));
            }
            if ($newQty) {
                $quoteItem->setData('qty',$newQty);
            }
            if ($selectedShippingAddressId && $swayDoveExpressPickupStore && count($rates) > 0) {
                $ratesNew = $this->customerBasedPricingHandler->calculatePriceForCustomer([
                    'selectedShippingAddressId' => $selectedShippingAddressId,
                    'swayDoveExpressPickupStore' => $swayDoveExpressPickupStore,
                    'quoteItem' => $quoteItem,
                    'rates' => $rates
                ]);
                $response['rates'] = $ratesNew;
                $quoteItem->setData('sway_dove_express_pickup_store', $swayDoveExpressPickupStore);
                $quoteItem->setData('sway_allow_shipping_methods_rates', json_encode($ratesNew));
                foreach ($ratesNew as $aaaa) {
                    if ($aaaa['carrier_code'] == $quoteItem->getData('selected_shipping_carrier_code')) {
                        $quoteItem->setData("shipping_amount",$aaaa['amount']);
                    }
                }
                $quoteItem->save();
            }

            return $result->setData($response);
        } catch (LocalizedException $e) {
            $response['message'] = $e->getMessage();
            $result->setHttpResponseCode(400);
        } catch (\Exception $e) {
            $response['message'] = __('Something went wrong');
            $result->setHttpResponseCode(500);
            $this->logger->critical($e->getMessage());
        }

        return $result->setData($response);
    }
}

<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\Checkout\Controller\Item;

use Magento\Checkout\Model\Session;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Response\Http;
use Magento\Framework\App\Response\HttpInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Result\PageFactory;
use Psr\Log\LoggerInterface;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;

/**
 * Class Sway\Checkout\Controller\Item\SaveShippingMethod
 */
class SaveShippingInformation implements HttpPostActionInterface
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var Json
     */
    protected $serializer;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var Http
     */
    protected $http;

    /**
     * @var \Magento\Checkout\Model\Session
     */
    private $checkoutSession;

    /**
     * @var MultiShippingInformationManagementInterface
     */
    private $shippingInformationManagement;

    /**
     * @var \Magento\Framework\App\Request\Http
     */
    private $request;

    /**
     * @var JsonFactory
     */
    private $resultJsonFactory;

    /**
     * Constructor
     *
     * @param JsonFactory $resultJsonFactory
     * @param RequestInterface $request
     * @param MultiShippingInformationManagementInterface $shippingInformationManagement
     * @param Session $checkoutSession
     * @param PageFactory $resultPageFactory
     * @param Json $json
     * @param LoggerInterface $logger
     * @param Http $http
     */
    public function __construct(
        JsonFactory $resultJsonFactory,
        \Magento\Framework\App\RequestInterface $request,
        \Sway\Checkout\Api\MultiShippingInformationManagementInterface $shippingInformationManagement,
        \Magento\Checkout\Model\Session $checkoutSession,
        PageFactory $resultPageFactory,
        Json $json,
        LoggerInterface $logger,
        Http $http
    ) {
        $this->resultJsonFactory = $resultJsonFactory;
        $this->request = $request;
        $this->shippingInformationManagement = $shippingInformationManagement;
        $this->checkoutSession = $checkoutSession;
        $this->resultPageFactory = $resultPageFactory;
        $this->serializer = $json;
        $this->logger = $logger;
        $this->http = $http;
    }

    /**
     * Execute view action
     *
     * @return ResultInterface
     */
    public function execute()
    {
        $resultJson = $this->resultJsonFactory->create();
        $response = [
            'message' => __('Success')
        ];
        try {
            /** @var \Magento\Quote\Model\Quote $quote */
            $quote = $this->checkoutSession->getQuote();
            $addressId = $this->request->getPost('address_id');
            $shippingCarrierCode = $this->request->getPost('shipping_carrier_code');
            $shippingMethodCode = $this->request->getPost('shipping_method_code');
            $quoteItemId = $this->request->getPost('quote_item_id');
            $item = $quote->getItemById($quoteItemId);
            if (!$item) {
                throw new NoSuchEntityException(__('Invalid Quote Item id %1', $quoteItemId));
            }
            if ($addressId) {
                $this->shippingInformationManagement->saveQuoteItemAddressByAddressId($quote, $quoteItemId, $addressId);
            }
            if ($shippingCarrierCode && $shippingMethodCode) {
                $this->shippingInformationManagement->saveQuoteItemShippingMethod(
                    $quote,
                    $quoteItemId,
                    $shippingMethodCode,
                    $shippingCarrierCode
                );
            }
            return $resultJson->setData($response);
        } catch (LocalizedException $e) {
            $response['message'] = $e->getMessage();
            $resultJson->setHttpResponseCode(400);
        } catch (\Exception $e) {
            $response['message'] = __('Something went wrong');
            $resultJson->setHttpResponseCode(500);
            $this->logger->critical($e);
        }

        return $resultJson->setData($response);
    }

    /**
     * Create json response
     *
     * @return Http|HttpInterface|ResultInterface
     */
    public function jsonResponse($response = '')
    {
        $this->http->getHeaders()->clearHeaders();
        $this->http->setHeader('Content-Type', 'application/json');
        return $this->http->setBody(
            $this->serializer->serialize($response)
        );
    }
}

<?php
declare(strict_types=1);

namespace Sway\AddressPopup\Controller\Cart;

use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Response\Http;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Result\PageFactory;
use Psr\Log\LoggerInterface;
use Magento\Checkout\Model\Session;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;

class Add implements HttpPostActionInterface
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
     * @var RequestInterface
     */
    protected $request;
    /**
     * @var Session
     */
    protected $session;
    /**
     * @var MultiShippingInformationManagementInterface
     */
    protected $informationShippingManagement;
    /**
     * @var JsonFactory
     */
    protected $resultJsonFactory;
    protected $cart;


    /**
     * @param PageFactory $resultPageFactory
     * @param Json $json
     * @param LoggerInterface $logger
     * @param Http $http
     * @param RequestInterface $request
     * @param Session $session
     * @param MultiShippingInformationManagementInterface $informationShippingManagement
     * @param JsonFactory $resultJsonFactory
     */
    public function __construct(
        PageFactory $resultPageFactory,
        Json $json,
        LoggerInterface $logger,
        Http $http,
        RequestInterface $request,
        Session $session,
        MultiShippingInformationManagementInterface $informationShippingManagement,
        JsonFactory $resultJsonFactory,
        \Magento\Checkout\Model\Cart $cart
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->serializer = $json;
        $this->logger = $logger;
        $this->http = $http;
        $this->request = $request;
        $this->session = $session;
        $this->informationShippingManagement = $informationShippingManagement;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->cart = $cart;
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
            $addressId = $this->request->getParam("address_id");
            $productId = $this->request->getParam("product_id");
            $quote = $this->session->getQuote();
            if (!$quote) {
                $quote = $this->cart->getQuote();
            }
            $items = $quote->getAllVisibleItems();
            $itemId = [];
            foreach ($items as $item) {
                if ($item->getProductId() == $productId) {
                    $itemId = $item->getId();
                }
            }
            $this->informationShippingManagement->saveQuoteItemAddressByAddressId($quote,$itemId,$addressId);
            $response ["status"] = 'true';
            $response ["message"] = 'Add to cart success';
            $response ["itemIds"] = $itemId;
            $response ["addressId"] = $addressId;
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
}

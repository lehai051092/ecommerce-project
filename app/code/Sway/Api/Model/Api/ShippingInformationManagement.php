<?php
declare(strict_types=1);

namespace Sway\Api\Model\Api;

use Exception;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Quote\Api\CartRepositoryInterface;
use Psr\Log\LoggerInterface;
use Sway\Api\Api\ShippingInformationManagementInterface;
use Sway\Api\Helper\Data as ApiHelper;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;

class ShippingInformationManagement implements ShippingInformationManagementInterface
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
     * @var MultiShippingInformationManagementInterface
     */
    private $shippingInformationManagement;

    /**
     * @var \Magento\Framework\App\Request\Http
     */
    private $request;

    /**
     * @var CartRepositoryInterface
     */
    private  $quoteRepository;

    /**
     * @var ApiHelper
     */
    private $apiHelper;

    /**
     * @param Request $request
     * @param MultiShippingInformationManagementInterface $shippingInformationManagement
     * @param PageFactory $resultPageFactory
     * @param Json $json
     * @param LoggerInterface $logger
     * @param CartRepositoryInterface $quoteRepository
     * @param ApiHelper $apiHelper
     */
    public function __construct(
        Request $request,
        MultiShippingInformationManagementInterface $shippingInformationManagement,
        PageFactory $resultPageFactory,
        Json $json,
        LoggerInterface $logger,
        CartRepositoryInterface $quoteRepository,
        ApiHelper $apiHelper
    ) {
        $this->request = $request;
        $this->shippingInformationManagement = $shippingInformationManagement;
        $this->resultPageFactory = $resultPageFactory;
        $this->serializer = $json;
        $this->logger = $logger;
        $this->quoteRepository = $quoteRepository;
        $this->apiHelper = $apiHelper;
    }

    /**
     * @param $customerId
     * @return int|null
     */
    public function addShippingMethod($customerId)
    {
        try {
            $param = $this->request->getBodyParams();

            if (!isset($param['shipping_carrier_code'])) {
                return $this->apiHelper->responseBadRequestError(__('Trường shipping_carrier_code không tồn tại.'));
            }
            $shippingCarrierCode = $param['shipping_carrier_code'];

            if (!isset($param['shipping_method_code'])) {
                return $this->apiHelper->responseBadRequestError(__('Trường shipping_method_code không tồn tại.'));
            }
            $shippingMethodCode = $param['shipping_method_code'];

            $addressId = $param['address_id'] ?? null;
            if (!$addressId) {
                return $this->apiHelper->responseBadRequestError(__('Trường address_id không tồn tại.'));
            }

            $quoteItemId = $param['quote_item_id'] ?? null;
            if (!$quoteItemId) {
                return $this->apiHelper->responseBadRequestError(__('Trường quote_item_id không tồn tại.'));
            }

            $quote = $this->quoteRepository->getActiveForCustomer($customerId);
            if (!$quote || $quote->isVirtual() || 0 == $quote->getItemsCount()) {
                return $this->apiHelper->responseBadRequestError('quote là ảo hoặc quote không có sản phẩm bên trong.');
            }

            $quoteItem = $quote->getItemById($quoteItemId);
            if (!$quoteItem || $quoteItem->getIsVirtual()) {
                return $this->apiHelper->responseBadRequestError('quoteItem không tồn tai.');
            }

            if ($shippingMethodCode === '' || $shippingCarrierCode === '') {
                $shippingMethodCode = '';
                $shippingCarrierCode = '';
                $quoteItem->setData('shipping_amount', 0);
                $quoteItem->setData('shipping_fee', 0);
            }

            $this->shippingInformationManagement->saveQuoteItemAddressByAddressIdApi($quote, $quoteItemId, $addressId);
            $this->shippingInformationManagement->saveQuoteItemShippingMethodApi(
                $quote,
                $quoteItemId,
                $shippingMethodCode,
                $shippingCarrierCode
            );

            return $this->apiHelper->responseSuccess([], __('Thêm phương thức vận chuyển thành công.'));
        } catch (Exception $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }
}

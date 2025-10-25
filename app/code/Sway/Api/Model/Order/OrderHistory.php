<?php
declare(strict_types=1);

namespace Sway\Api\Model\Order;

use Exception;
use Magento\Catalog\Helper\Image;
use Magento\Framework\App\Request\Http;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Sales\Api\OrderManagementInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;
use Psr\Log\LoggerInterface;
use Sway\Api\Helper\Data as ApiHelper;
use Sway\Api\Order\OrderHistoryInterface;
use Webkul\Marketplace\Helper\Data as WkHelper;
use Magento\Review\Model\ResourceModel\Review\CollectionFactory as ReviewCollectionFactory;
use Webkul\Marketplace\Model\OrdersFactory as MpOrdersModel;

class OrderHistory implements OrderHistoryInterface
{
    const ALLOW_FILTER_STATUS = [
        "canceled",
        "closed",
        "complete",
        "holded",
        "pending",
        "processing",
        "pending_payment",
        "delivering",
        "successful_delivery"
    ];
    const PAYMENT_GROUP_PENDING_PAYMENT = ['vnpay','vietqr'];
    /**
     * @var PageFactory
     */
    protected PageFactory $resultPageFactory;

    /**
     * @var Json
     */
    protected Json $serializer;

    /**
     * @var LoggerInterface
     */
    protected LoggerInterface $logger;
    /**
     * @var Http|Request
     */
    protected Http|Request $request;
    /**
     * @var Response
     */
    protected Response $response;
    /**
     * @var CollectionFactory
     */
    protected CollectionFactory $orderCollectionFactory;
    /**
     * @var OrderRepositoryInterface
     */
    protected OrderRepositoryInterface $orderRepository;

    /**
     * @var Image
     */
    protected $imageHelper;

    /**
     * @var WkHelper
     */
    protected $wkHelper;

    /**
     * @var ApiHelper
     */
    protected $apiHelper;

    /**
     * @var ReviewCollectionFactory
     */
    protected $reviewCollectionFactory;
    /**
     * @var OrderManagementInterface
     */
    protected $orderManagementInterface;
    /**
     * @var MpOrdersModel
     */
    protected $mpOrdersModel;

    /**
     * @param CollectionFactory $orderCollectionFactory
     * @param Request $request
     * @param PageFactory $resultPageFactory
     * @param Json $json
     * @param LoggerInterface $logger
     * @param Response $response
     * @param OrderRepositoryInterface $orderRepository
     * @param Image $imageHelper
     * @param WkHelper $wkHelper
     * @param ApiHelper $apiHelper
     * @param ReviewCollectionFactory $reviewCollectionFactory
     * @param MpOrdersModel $mpOrdersModel
     * @param OrderManagementInterface $orderManagementInterface
     */
    public function __construct(
        CollectionFactory        $orderCollectionFactory,
        Request                  $request,
        PageFactory              $resultPageFactory,
        Json                     $json,
        LoggerInterface          $logger,
        Response                 $response,
        OrderRepositoryInterface $orderRepository,
        Image                    $imageHelper,
        WkHelper                 $wkHelper,
        ApiHelper                $apiHelper,
        ReviewCollectionFactory  $reviewCollectionFactory,
        MpOrdersModel $mpOrdersModel,
        OrderManagementInterface $orderManagementInterface,
    )
    {
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->request = $request;
        $this->resultPageFactory = $resultPageFactory;
        $this->serializer = $json;
        $this->logger = $logger;
        $this->response = $response;
        $this->orderRepository = $orderRepository;
        $this->imageHelper = $imageHelper;
        $this->wkHelper = $wkHelper;
        $this->apiHelper = $apiHelper;
        $this->reviewCollectionFactory = $reviewCollectionFactory;
        $this->mpOrdersModel = $mpOrdersModel;
        $this->orderManagementInterface = $orderManagementInterface;
    }

    /**
     * @param int $customerId
     * @return int|null
     */
    public function getOrderCollectionByCustomerId($customerId)
    {
        try {
            $param = $this->request->getBodyParams();
            $status = $param['status'] ?? null;
            if (!$status || !in_array($status, self::ALLOW_FILTER_STATUS)) {
                return $this->apiHelper->responseBadRequestError('Vui lòng kiểm tra lại trạng thái hoá đơn.');
            } else {
                $orderData = [];
                $orderCollection = $this->orderCollectionFactory->create($customerId)->addFieldToSelect('*');
                if ($status =="pending_payment") {
                    $orderCollection = $orderCollection->addFieldToFilter('status', "pending")
                        ->setOrder(
                            'created_at',
                            'DESC'
                        )->load();
                    if ($orderCollection->getSize()) {
                        foreach ($orderCollection as $order) {
                            if ($order->getPayment() && in_array($order->getPayment()->getMethod(),self::PAYMENT_GROUP_PENDING_PAYMENT) && !$order->getInvoiceCollection()->count()) {
                                $data = $order->getData();
                                $data['item'] = $this->getItemData($order);
                                $orderData[] = $data;
                            }
                        }
                    }
                } elseif ($status =="pending") {
                    $orderCollection = $orderCollection->addFieldToFilter('status', ['in' => ['pending', 'need_confirm','waiting_delivery']])
                        ->setOrder(
                            'created_at',
                            'DESC'
                        )->load();
                    if ($orderCollection->getSize()) {
                        foreach ($orderCollection as $order) {
                            if (($order->getStatus() == "pending" && $order->getPayment() && !in_array($order->getPayment()->getMethod(),self::PAYMENT_GROUP_PENDING_PAYMENT))
                                || ($order->getStatus() == "need_confirm") || ($order->getStatus() == "waiting_delivery")) {
                                $data = $order->getData();
                                $data['item'] = $this->getItemData($order);
                                $orderData[] = $data;
                            }
                        }
                    }
                } else {
                    $orderCollection = $orderCollection->addFieldToFilter('status', $status)
                        ->setOrder(
                            'created_at',
                            'DESC'
                        )->load();
                    if ($orderCollection->getSize()) {
                        foreach ($orderCollection as $order) {
                            $data = $order->getData();
                            $data['item'] = $this->getItemData($order);
                            $data['can_review'] = true;

                            if ($status == 'complete') {
                                $products = [];
                                foreach($order->getAllItems() as $item) {
                                    $products[$item->getProductId()] = $item->getProductId();
                                }
                                $rating = $this->reviewCollectionFactory->create();
                                $collectionReview = $rating->addFieldToSelect('entity_pk_value')
                                    ->addFieldToFilter('entity_pk_value',['in'=>array_keys($products)])
                                    ->addFieldToFilter('customer_id',$customerId);
                                if ($collectionReview->count() > 0) {
                                    $data['can_review'] = false;
                                }
                            }

                            $orderData[] = $data;
                        }
                    }
                }
            }

            return $this->apiHelper->responseSuccess(
                [
                    'orders' => $orderData
                ],
                __('Lấy danh sách hoá đơn thành công.')
            );
        } catch (Exception $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * Order cancel
     *
     * @param int $orderId
     * @param int $customerId
     * @return bool
     */
    public function cancel($orderId, $customerId)
    {
        $status = ['pending', 'pending_payment'];
        $response = [];
        try {
            $order = $this->orderRepository->get($orderId);
            if ($order->canCancel() && in_array($order->getStatus(), $status) && $order->getCustomerId() == $customerId) {
                $this->orderManagementInterface->cancel($order->getEntityId());
                $mkOrderCollection = $this->getOrderSellerData($order->getEntityId());
                $mkOrderCollection->setTrackingNumber('canceled');
                $mkOrderCollection->setCarrierName('canceled');
                $mkOrderCollection->setIsCanceled(1);
                $mkOrderCollection->setOrderStatus('canceled');
                $mkOrderCollection->save();
                $response['message'] = __("Success");
                $response['status'] = ResponseConstraint::HTTP_OK;
            } else {
                $response['message'] = __("Error");
                $response["code"] = \Magento\Framework\Webapi\Exception::HTTP_BAD_REQUEST;
            }
            $response['params']['order_status'] = $order->getStatus();
        } catch (Exception $e) {
            $response['message'] = __('Something went wrong, %1', $e->getMessage());
            $response["code"] = \Magento\Framework\Webapi\Exception::HTTP_INTERNAL_ERROR;
            $this->logger->critical($e);
        }
        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($response))
            ->sendResponse();
    }

    /**
     * @param int $orderId
     * @param int $customerId
     * @return int|null
     */
    public function getOrderById($orderId, $customerId)
    {
        try {
            $orderCollection = $this->orderCollectionFactory->create($customerId)
                ->addFieldToSelect('*')
                ->addFieldToFilter('entity_id', $orderId)
                ->load();
            if (!$orderCollection->getSize()) {
                return $this->apiHelper->responseBadRequestError(__("Order id %1 is invalid", $orderId));
            } else {
                $order = $orderCollection->getFirstItem();
                $orderArray = $order->toArray() ?? [];
                $shopId = null;
                foreach ($order->getAllItems() as $item) {// One order have one item by sway logic
                    $shopId = $this->wkHelper->getSellerIdByProductId($item->getProductId());
                    $imageUrl = $this->imageHelper->init($item->getProduct(), 'small_image', ['type' => 'small_image'])->keepAspectRatio(true)->resize('75', '75')->getUrl();

                    $item = [
                        'price' => (int)$item->getOriginalPrice(),
                        'special_price' => (int)$item->getPrice(),
                        'quantity' => (int)$item->getQtyOrdered(),
                        'thumbnail' => $imageUrl,
                        'name' => $item->getProduct() ? $item->getProduct()->getName() : "Sản phẩm không còn phục vụ!",
                        'product_options' => $item->getProductOptions(),
                    ];
                }

                $orderArray['item'] = $item;
                $orderArray['payment_method'] = $order->getPayment()->getMethodInstance()->getTitle() ?? '';
                $orderArray['shipping_address'] = $order->getShippingAddress()->toArray() ?? [];
                $orderArray['shop'] = $this->wkHelper->getSellerInfo($shopId);

                return $this->apiHelper->responseSuccess(
                    [
                        'order' => $orderArray
                    ],
                    __('Lấy data của order ' . $orderId . 'thành công.')
                );
            }
        } catch (Exception $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    private function getItemData($order)
    {
        foreach ($order->getAllItems() as $item) {// One order have one item by sway logic
            $shopId = $this->wkHelper->getSellerIdByProductId($item->getProductId());
            $imageUrl = $this->imageHelper->init($item->getProduct(), 'small_image', ['type' => 'small_image'])->keepAspectRatio(true)->resize('75', '75')->getUrl();

            $item = [
                'price' => (int)$item->getOriginalPrice(),
                'special_price' => (int)$item->getPrice(),
                'quantity' => (int)$item->getQtyOrdered(),
                'thumbnail' => $imageUrl,
                'name' => $item->getProduct() ? $item->getProduct()->getName(): "Sản phầm đã bị xóa",
                'product_options' => $item->getProductOptions(),
                'shop' => $this->wkHelper->getSellerInfo($shopId),
                'product_id' => $item->getProductId()
            ];
        }

        return $item;
    }

    /**
     * @param $orderId
     * @param $customerId
     * @return mixed
     */
    public function getListOrderOrigin($orderId, $customerId)
    {
        $response = [];
        try {
            $orderCollection = $this->orderCollectionFactory->create($customerId)
                ->addFieldToSelect('*')
                ->addFieldToFilter('order_entity_origin', $orderId)
                ->load();
            $response['status'] = ResponseConstraint::HTTP_OK;
            $response['message'] = __("Success");
            $result = [];

            if ($orderCollection->getSize()) {
                foreach ($orderCollection as $order) {
                    if ($order->getCustomerId() == $customerId) {
                        $result[] = $order->getId();
                    }
                }
            }
            $response['order_ids'] = $result;
        } catch (Exception $e) {
            $response['message'] = __('Something went wrong');
            $response["code"] = \Magento\Framework\Webapi\Exception::HTTP_BAD_REQUEST;
            $this->logger->critical($e);
        }
        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($response))
            ->sendResponse();

    }

    public function getOrderSellerData($orderId)
    {
        return $this->mpOrdersModel->create()
            ->getCollection()
            ->addFieldToFilter('order_id', $orderId)->getFirstItem();
    }
}

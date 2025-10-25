<?php
declare(strict_types=1);

namespace Sway\Sales\Model;

use Magento\Framework\App\Request\Http;
use Magento\Framework\DataObject;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;
use Psr\Log\LoggerInterface;
use Sway\Sales\Api\RequestOrderActionInterface;
use Sway\DoveExpressShipping\Model\ResourceModel\History\CollectionFactory as HistoryCollectionFactory;
use \Sway\Checkout\Const\OrderStatus as ConstOrderStatus;
use Sway\Sales\Controller\Order\Refund;
use Webkul\Marketplace\Model\OrdersFactory as MpOrdersModel;
use Sway\Sales\Model\Notify;

class RequestOrderAction implements RequestOrderActionInterface
{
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
     * @var HistoryCollectionFactory
     */
    protected HistoryCollectionFactory $historyCollectionFactory;
    /**
     * @var MpOrdersModel
     */
    protected MpOrdersModel $mpOrdersModel;

    /**
     * @var Notify
     */
    protected Notify $notify;

    /**
     * @param CollectionFactory $orderCollectionFactory
     * @param Request $request
     * @param PageFactory $resultPageFactory
     * @param Json $json
     * @param LoggerInterface $logger
     * @param Response $response
     * @param OrderRepositoryInterface $orderRepository
     * @param HistoryCollectionFactory $historyCollectionFactory
     * @param MpOrdersModel $mpOrdersModel
     */
    public function __construct(
        CollectionFactory $orderCollectionFactory,
        Request           $request,
        PageFactory       $resultPageFactory,
        Json              $json,
        LoggerInterface   $logger,
        Response          $response,
        OrderRepositoryInterface $orderRepository,
        HistoryCollectionFactory $historyCollectionFactory,
        MpOrdersModel $mpOrdersModel,
        Notify $notify
    ) {
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->request = $request;
        $this->resultPageFactory = $resultPageFactory;
        $this->serializer = $json;
        $this->logger = $logger;
        $this->response = $response;
        $this->orderRepository = $orderRepository;
        $this->historyCollectionFactory = $historyCollectionFactory;
        $this->mpOrdersModel = $mpOrdersModel;
        $this->notify = $notify;
    }
    public function refund($orderId, $customerId)
    {
        $response = [];
        try {
            $order = $this->orderRepository->get($orderId);
            if ($order && $order->canCreditmemo() && $order->getCustomerId() == $customerId ) {
                $history = $this->getHistoryByOrderId($orderId);
                if ($history) {
                    $order->setData('is_reviewed_ship', true);
                    $history->setData('order_id', $order->getId());
                    $history->setData('is_reviewed_ship', true)->save();
                    $this->orderRepository->save($order);
                    $response['message'] = __("Refund request for order %1 successful!" , $order->getIncrementId());
                    $response['status'] = ResponseConstraint::HTTP_OK;
                    $response['params']['order_id'] = $order->getEntityId();

                    // Send email
                    $mkOrderCollection = $this->getOrderSellerData($orderId);
                    $this->notify->sendEmail($mkOrderCollection->getSellerId(),$order, Refund::NOTIFY_EMAIL_TEMPLATE);
                } else {
                    $response['message'] = __("Request denied, please check the information again!");
                    $response["code"]= \Magento\Framework\Webapi\Exception::HTTP_BAD_REQUEST;
                }
            } else {
                $response['message'] = __("Request denied, please check the information again!");
                $response["code"]= \Magento\Framework\Webapi\Exception::HTTP_BAD_REQUEST;
            }
        } catch (\Exception $e) {
            $response['message'] = __('Something went wrong, %1', $e->getMessage());
            $response["code"]= \Magento\Framework\Webapi\Exception::HTTP_INTERNAL_ERROR;
            $this->logger->critical($e);
        }
        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($response))
            ->sendResponse();
    }

    public function cancel($orderId, $customerId)
    {
        $response = [];
        try {
            $order = $this->orderRepository->get($orderId);
            if ($order &&
                $order->canCancel() &&
                $order->getState() !== Order::STATE_NEW && $order->getCustomerId() == $customerId) {
                $history = $this->getHistoryByOrderId($orderId);
                if ($history) {
                    $order->setData('is_canceled_ship', true);
                    $history->setData('is_canceled_ship', true)->save();
                    $this->orderRepository->save($order);
                    $response['message'] = __("Request cancel order %1 is success", $order->getIncrementId());
                    $response['status'] = ResponseConstraint::HTTP_OK;
                    $response['params']['order_id'] = $order->getEntityId();
                } else {
                    $response['message'] = __("Request denied, please check the information again!");
                    $response["code"] = \Magento\Framework\Webapi\Exception::HTTP_BAD_REQUEST;
                }
            } else {
                $response['message'] = __("Request denied, please check the information again!");
                $response["code"]= \Magento\Framework\Webapi\Exception::HTTP_BAD_REQUEST;
            }
        } catch (\Exception $e) {
            $response['message'] = __('Something went wrong, %1', $e->getMessage());
            $response["code"]= \Magento\Framework\Webapi\Exception::HTTP_INTERNAL_ERROR;
            $this->logger->critical($e);
        }
        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($response))
            ->sendResponse();
    }

    public function received($orderId, $customerId)
    {
        $response = [];
        try {
            $order = $this->orderRepository->get($orderId);
            if ($order &&
                $order->getState() === ConstOrderStatus::STATES_COMPLETE &&
                $order->getStatus() === ConstOrderStatus::STATUS_SUCCESSFUL_DELIVERY &&
                $order->getCustomerId() == $customerId ) {
//                $history = $this->getHistoryByOrderId($orderId);
//                if ($history->getOrderId()) {
//                    $history->setData('is_customer_received', true)->save();
//                }
                $order->setData('is_customer_received', true);
                $order->setStatus(Order::STATE_COMPLETE);
                $mkOrderCollection = $this->getOrderSellerData($orderId);
                $mkOrderCollection->setOrderStatus(Order::STATE_COMPLETE);
                $mkOrderCollection->save();
                $this->orderRepository->save($order);
                $response['message'] = __("The order %1 has been confirmed to be delivered successfully.", $order->getEntityId());
                $response['status'] = ResponseConstraint::HTTP_OK;
                $response['params']['order_id'] = $order->getIncrementId();
            } else {
                $response['message'] = __("Request denied, please check the information again!");
                $response["code"]= \Magento\Framework\Webapi\Exception::HTTP_BAD_REQUEST;
            }
        } catch (\Exception $e) {
            $response['message'] = __('Something went wrong, %1', $e->getMessage());
            $response["code"]= \Magento\Framework\Webapi\Exception::HTTP_INTERNAL_ERROR;
            $this->logger->critical($e);
        }
        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($response))
            ->sendResponse();
    }

    /**
     * @param $orderId
     * @return DataObject
     */
    public function getHistoryByOrderId($orderId)
    {
        return $this->historyCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('order_id', $orderId)
            ->getFirstItem();
    }

    public function getOrderSellerData($orderId)
    {
        return $this->mpOrdersModel->create()
            ->getCollection()
            ->addFieldToFilter('order_id', $orderId)->getFirstItem();
    }
}

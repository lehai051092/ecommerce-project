<?php
declare(strict_types=1);

namespace Sway\VietQR\Model\Api;

use Exception;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\DB\TransactionFactory;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Sales\Api\Data\OrderInterfaceFactory;
use Magento\Sales\Api\Data\TransactionInterface;
use Magento\Sales\Api\OrderPaymentRepositoryInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Api\TransactionRepositoryInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Email\Sender\InvoiceSender;
use Magento\Sales\Model\Order\Payment\Transaction\BuilderInterfaceFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Sales\Model\Service\InvoiceService;
use Sway\Api\Helper\Data as ApiHelper;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\VietQR\Api\VietQRInterface;
use Sway\VietQR\Logger\Logger;
use Sway\VietQR\Model\Rest\VietQRApi;

class VietQR implements VietQRInterface
{
    /**
     * @var ApiHelper
     */
    private $apiHelper;

    /**
     * @var VietQRApi
     */
    private $vietQRApi;

    /**
     * @var Order
     */
    private $order;
    /**
     * @var Logger
     */
    private $logger;
    /**
     * @var OrderPaymentRepositoryInterface
     */
    private OrderPaymentRepositoryInterface $orderPaymentRepository;
    /**
     * @var TransactionRepositoryInterface
     */
    private TransactionRepositoryInterface $transactionRepository;
    /**
     * @var InvoiceSender
     */
    private InvoiceSender $invoiceSender;
    /**
     * @var BuilderInterfaceFactory
     */
    private BuilderInterfaceFactory $transactionBuilderFactory;
    /**
     * @var InvoiceService
     */
    private InvoiceService $invoiceService;
    /**
     * @var DoveExpressConfig
     */
    private DoveExpressConfig $doveExpressConfig;
    /**
     * @var OrderRepositoryInterface
     */
    private OrderRepositoryInterface $orderRepository;
    /**
     * @var OrderInterfaceFactory
     */
    private OrderInterfaceFactory $orderFactory;
    /**
     * @var Request
     */
    private Request $request;
    /**
     * @var TransactionFactory
     */
    private TransactionFactory $transactionFactory;
    /**
     * @var ResourceConnection
     */
    private ResourceConnection $resourceConnection;

    /**
     * @param ApiHelper $apiHelper
     * @param VietQRApi $vietQRApi
     * @param Order $order
     * @param OrderPaymentRepositoryInterface $orderPaymentRepository
     * @param TransactionRepositoryInterface $transactionRepository
     * @param InvoiceSender $invoiceSender
     * @param BuilderInterfaceFactory $transactionBuilderFactory
     * @param InvoiceService $invoiceService
     * @param OrderInterfaceFactory $orderFactory
     * @param OrderRepositoryInterface $orderRepository
     * @param DoveExpressConfig $doveExpressConfig
     * @param Request $request
     * @param TransactionFactory $transactionFactory
     * @param Logger $logger
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(
        ApiHelper                       $apiHelper,
        VietQRApi                       $vietQRApi,
        Order                           $order,
        OrderPaymentRepositoryInterface $orderPaymentRepository,
        TransactionRepositoryInterface  $transactionRepository,
        InvoiceSender                   $invoiceSender,
        BuilderInterfaceFactory         $transactionBuilderFactory,
        InvoiceService                  $invoiceService,
        OrderInterfaceFactory           $orderFactory,
        OrderRepositoryInterface        $orderRepository,
        DoveExpressConfig               $doveExpressConfig,
        Request                         $request,
        TransactionFactory              $transactionFactory,
        Logger                          $logger,
        ResourceConnection              $resourceConnection
    ) {
        $this->apiHelper = $apiHelper;
        $this->vietQRApi = $vietQRApi;
        $this->order = $order;
        $this->transactionRepository = $transactionRepository;
        $this->orderPaymentRepository = $orderPaymentRepository;
        $this->invoiceSender = $invoiceSender;
        $this->transactionBuilderFactory = $transactionBuilderFactory;
        $this->invoiceService = $invoiceService;
        $this->orderFactory = $orderFactory;
        $this->orderRepository = $orderRepository;
        $this->doveExpressConfig = $doveExpressConfig;
        $this->request = $request;
        $this->transactionFactory = $transactionFactory;
        $this->logger = $logger;
        $this->resourceConnection = $resourceConnection;
    }

    /**
     * @return int|null
     */
    public function generate($orderIds)
    {
        try {
            $addInfo = 'SW ';
            $amount = 0;

            foreach ($orderIds as $orderId) {
                $order = $this->order->load($orderId);
                $addInfo .= $order->getId() .' ';
                if ($order->getData('use_prepayment_deposit')) {
                    $amount += $order->getData('total_deposit_amount');
                } else {
                    $amount += $order->getGrandTotal();
                }
            }
            $addInfo.="END";

            $requestBody['amount'] = $amount;
            $requestBody['addInfo'] = $addInfo;
            $vietQRData = $this->vietQRApi->handleGenerateQRCode($requestBody);

            return $this->apiHelper->responseSuccess(
                [
                    'vietQRData' => $vietQRData,
                ],
                __('Gen VietQR thành công!')
            );
        } catch (Exception $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @return int|null
     */
    public function fallback()
    {
        $transitionData = $this->request->getBodyParams();
        try {
            $orderIncrementUpdate = $this->processInvoiceOrder($transitionData);

            if ($orderIncrementUpdate) {
                return $this->apiHelper->responseSuccess(
                    [
                        'transitionData' => $transitionData,
                        'order_increment_id' => $orderIncrementUpdate,
                    ],
                    __('Thanh toán thành công cho các đơn hàng %1!', implode(",", $orderIncrementUpdate))
                );
            } else {
                return $this->apiHelper->responseBadRequestError(
                    __('Thanh toán không thành công, vui lòng kiểm tra lại nội dung giao dich')
                );
            }

        } catch (Exception $e) {
            $this->logger->info($e->getMessage());
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @param $orderIds
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function processInvoiceOrder($transitionData)
    {
        $this->logger->info(__METHOD__);
        $orderUpdate = $orderIncrementUpdate = [];
        $pattern = '/SW(.*?)END/';
        if (array_key_exists("content", $transitionData)) {
            preg_match($pattern, $transitionData['content'], $match);
            $ordersList = $match[1] ?? "";
            $orderIds = $ordersList ? explode(" ", $ordersList) : [];
            $transitionId = $transitionData['id'];
            $amountPair = $this->checkAmountPair($orderIds);
            if ($amountPair == $transitionData['transferAmount'] && !empty($orderIds)) {
                $transitionVietQRDataSave = [];
                foreach ($orderIds as $orderId) {
                    $order = $this->orderFactory->create()->load($orderId);
                    $orderIncrementId = $order->getIncrementId();
                    $this->logger->info(sprintf('$order: %s', $orderIncrementId));
                    if ($order->canInvoice()) {
                        $orderUpdate[] = $order->getId();
                        $orderIncrementUpdate[] = $orderIncrementId;
                        $payment = $order->getPayment();
                        $payment->setLastTransactionId($transitionId);
                        $payment->setTransactionId($transitionId);
                        $payment->setAdditionalInformation($transitionData);

                        $order->setPayment($payment);

                        $invoice = $this->invoiceService->prepareInvoice($order);
                        $invoice->setTransactionId($transitionId);
                        $invoice->register();
                        $invoice->pay();
                        $invoice->getOrder()->setIsInProcess(true);

                        /** @var \Magento\Framework\DB\Transaction $transactionSave */
                        $transactionSave = $this->transactionFactory->create()
                            ->addObject($invoice)
                            ->addObject($invoice->getOrder());
                        $transactionSave->save();
                        $this->logger->info(sprintf('$invoice: %s', $invoice->getIncrementId()));

                        $message = __('Payment successfully.');
                        $trans = $this->transactionBuilderFactory->create();
                        $transaction = $trans->setPayment($payment)
                            ->setOrder($order)
                            ->setTransactionId($transitionId)
                            ->setAdditionalInformation([])
                            ->setFailSafe(true)
                            ->build(TransactionInterface::TYPE_CAPTURE);
                        $payment->addTransactionCommentsToOrder($transaction, $message);
                        $this->orderPaymentRepository->save($payment);
                        $this->transactionRepository->save($transaction);
                        $mkpOrder = $this->doveExpressConfig->getMkpOrderByOrderId($order->getEntityId());
                        $order->setStatus(ConstOrderStatus::STATUS_NEED_CONFIRM);
                        $order->setState(ConstOrderStatus::STATES_PROCESSING);
                        $transitionVietQRDataSave[]= [
                            "vietqr_transition" => $transitionId,
                            "order_id" => $order->getId(),
                        ];
                        $mkpOrder?->setData('order_status', ConstOrderStatus::STATUS_NEED_CONFIRM)->save();

                        $this->orderRepository->save($order);
                        if (!$invoice->getEmailSent()) {
                            $invoiceSender = $this->invoiceSender;
                            $invoiceSender->send($invoice);
                            $order->addRelatedObject($invoice);
                            $order->addCommentToStatusHistory(
                                __('Your Invoice for Order ID #%1.', $order->getIncrementId())
                            )->setIsCustomerNotified(true);
                        }
                        $this->logger->info(sprintf('created invoice for order: %s', $orderIncrementId));
                    } elseif (!$order->canInvoice() || $order->hasInvoices()) {
                        $this->logger->info(
                            sprintf(
                                'Can not create invoice: orderCanInvoice: %s, hasInvoices: %s',
                                (int)$order->canInvoice(),
                                (int)$order->hasInvoices()
                            )
                        );
                    }
                }
            }
            $connection = $this->resourceConnection->getConnection();
            $tableVietQrTransitionDetail = $connection->getTableName("vietqr_transition_details");
            if (!empty($transitionVietQRDataSave)) {
                $connection->insertOnDuplicate($tableVietQrTransitionDetail, $transitionVietQRDataSave);
            }
            $tableName = $connection->getTableName("transition_payment_qr");
            $transitionDataUpdate = [
                'gateway' => $transitionData['gateway'],
                'transactionDate' => $transitionData['transactionDate'],
                'transferAmount' => $transitionData['transferAmount'],
                'code' => $transitionData['code'],
                'content' => $transitionData['content'],
                'referenceCode' => $transitionData['referenceCode'],
                'description' => $transitionData['description'],
                'order_ids' => !empty($orderUpdate) ? implode(",", $orderUpdate) : null,
                'id' => $transitionData['id'],
                'status' => $orderIncrementUpdate ? "success" : "error",
            ];
            $connection->insertOnDuplicate($tableName, $transitionDataUpdate);

        }
        return $orderIncrementUpdate;
    }

    /**
     * @param $orderIds
     * @return float|int|mixed|void|null
     */
    public function checkAmountPair($orderIds)
    {
        $amount = 0;
        foreach ($orderIds as $orderId) {
            $order = $this->orderFactory->create()->load($orderId);
            if ($order->getData('use_prepayment_deposit')) {
                $amount += $order->getData('total_deposit_amount');
            } else {
                $amount += $order->getGrandTotal();
            }
        }
        return $amount;

    }
}

<?php
declare(strict_types=1);

namespace Sway\VNPAY\Model;

use Magento\Framework\App\RequestInterface;
use Magento\Framework\DB\TransactionFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\HTTP\Client\CurlFactory;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\Stdlib\DateTime;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Payment\Model\InfoInterface;
use Magento\Paypal\Model\Info;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\Data\OrderInterfaceFactory;
use Magento\Sales\Api\Data\TransactionInterface;
use Magento\Sales\Api\OrderPaymentRepositoryInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Api\TransactionRepositoryInterface;
use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Email\Sender\InvoiceSender;
use Magento\Sales\Model\Order\Payment\Transaction;
use Magento\Sales\Model\Order\Payment\Transaction\BuilderInterface;
use Magento\Sales\Model\Order\Payment\Transaction\BuilderInterfaceFactory;
use Magento\Sales\Model\Service\InvoiceService;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\VNPAY\Helper\Config;
use Sway\VNPAY\Logger\Logger;

/**
 * Class Sway\VNPAY\Model\Checkout
 */
class Checkout
{
    const STATUS_CAN_REPAYMENT = ['pending', 'pending_payment'];
    const VNP_CREATE_PAYMENT_URL_COMMAND = 'pay';

    const FULL_REFUND_TRANSACTION_TYPE = '02';

    const PARTIAL_REFUND_TRANSACTION_TYPE = '03';

    /**
     * @var string[]
     */
    protected $_vnpResponseCode = [
        '00' => "Successful transaction.",
        '01' => "Transaction already exists.",
        '02' => "Invalid merchant (please check vnp_TmnCode).",
        '03' => "Data sent in an incorrect format.",
        '04' => "Transaction initiation unsuccessful due to the website being temporarily locked.",
        '05' => "Transaction unsuccessful due to: Customer entered an incorrect password too many times. Please retry the transaction.",
        '06' => "Transaction unsuccessful due to: Customer entered an incorrect transaction authentication password (OTP). Please retry the transaction.",
        '07' => "Transaction suspected to be fraudulent.",
        '09' => "Transaction unsuccessful due to: Customer's card/account not registered for Internet Banking services at the bank.",
        '10' => "Transaction unsuccessful due to: Customer failed to verify card/account information correctly more than 3 times.",
        '11' => "Transaction unsuccessful due to: Payment waiting period has expired. Please initiate the transaction again.",
        '12' => "Transaction unsuccessful due to: Customer's card/account is locked.",
        '51' => "Transaction unsuccessful due to: Insufficient balance in the customer's account to complete the transaction.",
        '65' => "Transaction unsuccessful due to: Customer's account has exceeded the daily transaction limit.",
        '08' => "Transaction unsuccessful due to: The bank's system is undergoing maintenance. Please refrain from using this bank's card/account temporarily.",
        '99' => "An error occurred during the transaction process.",
    ];

    /**
     * @var string[]
     */
    protected $_refundResponseCode = [
        '02' => "Total refund amount exceeds the original amount.",
        '03' => "Data sent in an incorrect format.",
        '04' => "Full refund not allowed after a partial refund.",
        '13' => "Only partial refunds are allowed.",
        '91' => "No refund request transaction found.",
        '93' => "Invalid refund amount. The refund amount must be less than or equal to the payment amount.",
        '94' => "Duplicate request within the API's time limit (Limited to 5 minutes).",
        '95' => "This transaction was unsuccessful on the VNPAY side. VNPAY has rejected the request.",
        '97' => "Invalid signature.",
        '98' => "Timeout Exception.",
        '99' => "Unknown error.",
    ];

    /**
     * @var \Sway\VNPAY\Helper\Config
     */
    private $config;

    /**
     * @var \Sway\VNPAY\Logger\Logger
     */
    private $logger;

    /**
     * @var OrderRepositoryInterface
     */
    private $orderRepository;

    /**
     * @var \Magento\Sales\Api\Data\OrderInterfaceFactory
     */
    private $orderFactory;

    /**
     * @var \Magento\Sales\Model\Service\InvoiceService
     */
    private $invoiceService;

    /**
     * @var Transaction\BuilderInterfaceFactory
     */
    private $transactionBuilderFactory;

    /**
     * @var \Magento\Sales\Model\Order\Email\Sender\InvoiceSender
     */
    private $invoiceSender;

    /**
     * @var TransactionRepositoryInterface
     */
    private $transactionRepository;

    /**
     * @var OrderPaymentRepositoryInterface
     */
    private $orderPaymentRepository;

    /**
     * @var \Magento\Framework\DB\TransactionFactory
     */
    private $transactionFactory;

    /**
     * @var \Magento\Framework\HTTP\Client\CurlFactory
     */
    private $curlFactory;

    /**
     * @var \Magento\Framework\Stdlib\DateTime\TimezoneInterface
     */
    private $timezone;

    /**
     * @var \Magento\Framework\Serialize\SerializerInterface
     */
    private $serializer;

    protected DoveExpressConfig $doveExpressConfig;

    /**
     * @param SerializerInterface $serializer
     * @param TimezoneInterface $timezone
     * @param CurlFactory $curlFactory
     * @param TransactionFactory $transactionFactory
     * @param OrderPaymentRepositoryInterface $orderPaymentRepository
     * @param TransactionRepositoryInterface $transactionRepository
     * @param InvoiceSender $invoiceSender
     * @param BuilderInterfaceFactory $transactionBuilderFactory
     * @param InvoiceService $invoiceService
     * @param OrderInterfaceFactory $orderFactory
     * @param OrderRepositoryInterface $orderRepository
     * @param Config $config
     * @param Logger $logger
     */
    public function __construct(
        \Magento\Framework\Serialize\SerializerInterface $serializer,
        \Magento\Framework\Stdlib\DateTime\TimezoneInterface $timezone,
        \Magento\Framework\HTTP\Client\CurlFactory $curlFactory,
        \Magento\Framework\DB\TransactionFactory $transactionFactory,
        \Magento\Sales\Api\OrderPaymentRepositoryInterface $orderPaymentRepository,
        \Magento\Sales\Api\TransactionRepositoryInterface $transactionRepository,
        \Magento\Sales\Model\Order\Email\Sender\InvoiceSender $invoiceSender,
        \Magento\Sales\Model\Order\Payment\Transaction\BuilderInterfaceFactory $transactionBuilderFactory,
        \Magento\Sales\Model\Service\InvoiceService $invoiceService,
        \Magento\Sales\Api\Data\OrderInterfaceFactory $orderFactory,
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository,
        DoveExpressConfig $doveExpressConfig,
        \Sway\VNPAY\Helper\Config $config,
        \Sway\VNPAY\Logger\Logger $logger
    ) {
        $this->serializer = $serializer;
        $this->timezone = $timezone;
        $this->curlFactory = $curlFactory;
        $this->transactionFactory = $transactionFactory;
        $this->orderPaymentRepository = $orderPaymentRepository;
        $this->transactionRepository = $transactionRepository;
        $this->invoiceSender = $invoiceSender;
        $this->transactionBuilderFactory = $transactionBuilderFactory;
        $this->invoiceService = $invoiceService;
        $this->orderFactory = $orderFactory;
        $this->orderRepository = $orderRepository;
        $this->doveExpressConfig = $doveExpressConfig;
        $this->config = $config;
        $this->logger = $logger;
    }

    /**
     * @param \Magento\Sales\Model\ResourceModel\Order\Collection $orders
     * @return false|string
     */
    public function createPaymentUrlMultiOrder($orders)
    {
        $this->logger->info(__METHOD__);
        $config = $this->config;
        $returnUrl = $config->getReturnUrl();
        $incrementIDs = [];
        /** @var \Magento\Sales\Model\Order $order */
        $totalDepositAmount = 0;
        $totalAmount = 0;
        foreach ($orders as $order) {
            $amount = $order->getTotalDue();
            if (!in_array($order->getStatus(),self::STATUS_CAN_REPAYMENT)){
                continue;
            }
            if ($order->getData('total_deposit_amount') && $order->getData('use_prepayment_deposit')) {
                $depositAmount = $order->getData('total_deposit_amount');
                $totalDepositAmount += round($depositAmount * 100, 0);
            }
            $totalAmount += round($amount * 100, 0);
            $incrementIDs[] = $order->getIncrementId();
        }

        $totalAmount = $totalDepositAmount ?: $totalAmount;

        $inputData = [
            'vnp_Version' => $config->getVnpVersion(),
            'vnp_TmnCode' => $config->getTmnCode(),
            'vnp_Amount' => $totalAmount,
            'vnp_Command' => self::VNP_CREATE_PAYMENT_URL_COMMAND,
            'vnp_CreateDate' => date('YmdHis', strtotime($order->getCreatedAt())),
            'vnp_CurrCode' => $config->getCurrencyCode(),
            'vnp_IpAddr' => $order->getRemoteIp() ?: '127.0.0.1',
            'vnp_Locale' => $config->getLocale(),
            'vnp_OrderInfo' => implode(',', $incrementIDs),
            'vnp_OrderType' => 'other',
            'vnp_ReturnUrl' => $returnUrl,
            'vnp_TxnRef' => implode('_', $incrementIDs),
        ];
        $url = $config->getPaymentUrl();
        ksort($inputData);
        $query = '';
        $vnpPaymentUrl = false;
        $this->logger->info(sprintf('Create Payment link for multi Order, list OrderId : %s', implode(',', $incrementIDs)));
        $this->logger->info(sprintf('Data: %s', $this->serializer->serialize($inputData)));

        foreach ($inputData as $key => $value) {
            $query .= urlencode($key) . '=' . urlencode((string) $value) . '&';
        }
        $query = rtrim($query, '&');

        $SECURE_SECRET = $config->getSecretKey();
        if (isset($SECURE_SECRET)) {
            $vnpSecureHash = hash_hmac('sha512', $query, $SECURE_SECRET);
            $this->logger->info(sprintf('vnpSecureHash: %s', $vnpSecureHash));
            $vnpPaymentUrl = $url . '?' . $query . '&';
            $vnpPaymentUrl .= 'vnp_SecureHash=' . $vnpSecureHash;
        }
        $this->logger->info(sprintf('Payment URL: %s', $vnpPaymentUrl));
        /** @var \Magento\Sales\Model\Order $order */
        foreach ($orders as $order) {
            $extensionAttribute = $order->getExtensionAttributes();
            $extensionAttribute->setIsPaymentFailure(0);
            $order->setIsPaymentFailure(0);
            $order->setExtensionAttributes($extensionAttribute);
            $this->orderRepository->save($order);
        }
        return $vnpPaymentUrl;
    }

    /**
     * @param \Magento\Sales\Api\Data\OrderInterface $order
     * @return false|string
     */
    public function createPaymentUrl($order)
    {
        $this->logger->info(__METHOD__);
        $config = $this->config;
        $incrementID = $order->getIncrementId();
        $returnUrl = $config->getReturnUrl();
        $amount = $order->getTotalDue();
        if ($order->getData('total_deposit_amount') && $order->getData('use_prepayment_deposit')) {
            $amount = $order->getData('total_deposit_amount');
        }
        $amount = round($amount * 100, 0);
        if (!in_array($order->getStatus(),self::STATUS_CAN_REPAYMENT)){
            $amount = 0;
        }
        $inputData = [
            'vnp_Version' => $config->getVnpVersion(),
            'vnp_TmnCode' => $config->getTmnCode(),
            'vnp_Amount' => $amount,
            'vnp_Command' => self::VNP_CREATE_PAYMENT_URL_COMMAND,
            'vnp_CreateDate' => date('YmdHis', strtotime('now')),
            'vnp_CurrCode' => $config->getCurrencyCode(),
            'vnp_IpAddr' => $order->getRemoteIp() ?: '127.0.0.1',
            'vnp_Locale' => $config->getLocale(),
            'vnp_OrderInfo' => $incrementID,
            'vnp_OrderType' => 'other',
            'vnp_ReturnUrl' => $returnUrl,
            'vnp_TxnRef' => $incrementID,
        ];
        $url = $config->getPaymentUrl();
        ksort($inputData);
        $query = '';
        $vnpPaymentUrl = false;
        $this->logger->info(sprintf('Create Payment link for OrderId: %s', $incrementID));
        $this->logger->info(sprintf('Data: %s', $this->serializer->serialize($inputData)));

        foreach ($inputData as $key => $value) {
            $query .= urlencode($key) . '=' . urlencode((string) $value) . '&';
        }
        $query = rtrim($query, '&');

        $SECURE_SECRET = $config->getSecretKey();
        if (isset($SECURE_SECRET)) {
            $vnpSecureHash = hash_hmac('sha512', $query, $SECURE_SECRET);
            $this->logger->info(sprintf('vnpSecureHash: %s', $vnpSecureHash));
            $vnpPaymentUrl = $url . '?' . $query . '&';
            $vnpPaymentUrl .= 'vnp_SecureHash=' . $vnpSecureHash;
        }
        $this->logger->info(sprintf('Payment URL: %s', $vnpPaymentUrl));
        $order = $this->orderFactory->create()->loadByIncrementId($incrementID);
        $extensionAttribute = $order->getExtensionAttributes();
        $extensionAttribute->setIsPaymentFailure(0);
        $order->setIsPaymentFailure(0);
        $order->setExtensionAttributes($extensionAttribute);
        $this->orderRepository->save($order);
        return $vnpPaymentUrl;
    }

    /**
     * @param RequestInterface $request
     * @return array
     */
    public function processIpnRequest($request)
    {
        $config = $this->config;
        $vnpSecureHash = $request->getParam('vnp_SecureHash', '');
        $secureSecretKey = $config->getSecretKey();
        $responseParams = $request->getParams();
        $vnpResponseCode = $request->getParam('vnp_ResponseCode', '');
        $inputData = [];
        foreach ($responseParams as $key => $value) {
            $inputData[$key] = $value;
        }
        unset($inputData['vnp_SecureHashType']);
        unset($inputData['vnp_SecureHash']);
        ksort($inputData);
        $i = 0;
        $hashData = '';
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key). "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }
        $returnData = [];
        $secureHash = hash_hmac('sha512', $hashData, $secureSecretKey);
        $this->logger->info(sprintf('vnp_SecureHash: %s', $vnpSecureHash));
        $this->logger->info(sprintf('secureHash: %s', $secureHash));
        $this->logger->info(sprintf('vnp_ResponseCode: %s', $vnpResponseCode));

        try {
            if ($secureHash == $vnpSecureHash) {
                $this->processInvoiceOrder($request);
            } else {
                $returnData['RspCode'] = '97';
                $returnData['Message'] = __('Chu ky khong hop le');
            }
        } catch (\Exception $e) {
            $this->logger->critical($e);
            $returnData['RspCode'] = '99';
            $returnData['Message'] = __('Unknow error');
        }

        return $returnData;
    }

    /**
     * @param RequestInterface $request
     * @throws LocalizedException
     */
    public function processInvoiceOrder(RequestInterface $request)
    {
        $this->logger->info(__METHOD__);
        $vnpTxnRef = $request->getParam('vnp_TxnRef');
        $vnp_TransactionNo = $request->getParam('vnp_TransactionNo');
        $vnp_Amount = $request->getParam('vnp_Amount');
        $this->logger->info(sprintf('prepare create invoice for order: %s', $vnpTxnRef));
        $orderIncrementIds = explode('_', $vnpTxnRef);

        foreach ($orderIncrementIds as $orderIncrementId) {
            $order = $this->orderFactory->create()->loadByIncrementId($orderIncrementId);
            $this->logger->info(sprintf('$order: %s', $order->getIncrementId()));
            if ($order->canInvoice()) {
                $payment = $order->getPayment();
                $payment->setLastTransactionId($vnp_TransactionNo);
                $payment->setTransactionId($vnp_TransactionNo);
                $payment->setAdditionalInformation($request->getParams());

                $order->setPayment($payment);

                $invoice = $this->invoiceService->prepareInvoice($order);
                $invoice->setTransactionId($vnp_TransactionNo);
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
                    ->setTransactionId($vnp_TransactionNo)
                    ->setAdditionalInformation([])
                    ->setFailSafe(true)
                    ->build(TransactionInterface::TYPE_CAPTURE);
                $payment->addTransactionCommentsToOrder($transaction, $message);
                $this->orderPaymentRepository->save($payment);
                $this->transactionRepository->save($transaction);
                $mkpOrder = $this->doveExpressConfig->getMkpOrderByOrderId($order->getEntityId());
                $order->setStatus(ConstOrderStatus::STATUS_NEED_CONFIRM);
                $order->setState(ConstOrderStatus::STATES_PROCESSING);
                $mkpOrder?->setData('order_status', ConstOrderStatus::STATUS_NEED_CONFIRM )->save();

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
                        (int) $order->canInvoice(),
                        (int) $order->hasInvoices()
                    )
                );
            }
        }
    }

    /**
     * @param RequestInterface $request
     */
    public function processFailureOrder(RequestInterface $request)
    {
        $this->logger->info(__METHOD__);
        $vnpTxnRef = $request->getParam('vnp_TxnRef');
        $orderIncrementIds = explode('_', $vnpTxnRef);
        $this->logger->info($vnpTxnRef);
        foreach ($orderIncrementIds as $orderIncrementId) {
            $vnp_ResponseCode = $request->getParam('vnp_ResponseCode');
            $response_Desc = $this->getResponseDescription($vnp_ResponseCode);
            $order = $this->orderFactory->create()->loadByIncrementId($orderIncrementId);
            $this->logger->info($order->getId());
            $order->addCommentToStatusHistory($response_Desc);
            $extensionAttribute = $order->getExtensionAttributes();
            $extensionAttribute->setIsPaymentFailure(1);
            $order->setIsPaymentFailure(1);
            $order->setExtensionAttributes($extensionAttribute);
            $this->orderRepository->save($order);
        }
    }

    /**
     * @param \Magento\Payment\Model\InfoInterface $payment
     * @param $amount
     * @return true
     * @throws LocalizedException
     */
    public function refund(\Magento\Payment\Model\InfoInterface $payment, $amount)
    {
        $this->logger->info(__METHOD__);
        $additionalInformation = $payment->getAdditionalInformation();
        $vnp_TxnRef = $additionalInformation['vnp_TxnRef'];
        $orderIncrementIds = explode('_', $vnp_TxnRef);
        $canRefundMore = $payment->getCreditmemo()->getInvoice()->canRefund();
        if (count($orderIncrementIds) >= 2) {
            $transactionType = self::PARTIAL_REFUND_TRANSACTION_TYPE;
        } else {
            $transactionType = $canRefundMore ? self::PARTIAL_REFUND_TRANSACTION_TYPE : self::FULL_REFUND_TRANSACTION_TYPE;
        }

        $this->logger->info(__METHOD__);
        /** @var \Magento\Sales\Model\Order\Payment $payment */
        $client = $this->curlFactory->create();
        $order = $payment->getOrder();
        $orderIncrementId = $order->getIncrementId();
        $vnpCommand = 'refund';

        $order = $payment->getOrder();
        if ($order->getData('total_deposit_amount') && $order->getData('use_prepayment_deposit')) {
            $depositAmount = $order->getData('total_deposit_amount');
            if ($amount >= $depositAmount) {
                $amount = $depositAmount;
                $transactionType = self::FULL_REFUND_TRANSACTION_TYPE;
            }
        }

        $date = new \DateTime('');
        $date->setTimezone(new \DateTimeZone($this->timezone->getConfigTimezone()));
        $vnpRequestId = sprintf('%s-%s-%s', $orderIncrementId, $vnpCommand, $date->format('YmdHis'));

        $this->logger->info(sprintf('prepare refund order: %s', $orderIncrementId));
        $additionalInformation = $payment->getAdditionalInformation();

        $ispTxnRequest = [
            "vnp_RequestId" => $vnpRequestId,
            "vnp_Version" => $this->config->getVnpVersion(),
            "vnp_Command" => $vnpCommand,
            "vnp_TmnCode" => $this->config->getTmnCode(),
            "vnp_TransactionType" => $transactionType,
            "vnp_TxnRef" => $additionalInformation['vnp_TxnRef'],
            "vnp_Amount" => round($amount * 100, 0),
            "vnp_OrderInfo" => __('Refund order %1', $orderIncrementId),
            "vnp_TransactionNo" => $additionalInformation['vnp_TransactionNo'],
            "vnp_TransactionDate" => date('YmdHis', strtotime($order->getCreatedAt())),
            "vnp_CreateDate" => $date->format('YmdHis'),
            "vnp_CreateBy" => 'Magento Admin',
            "vnp_IpAddr" => $payment->getOrder()->getRemoteIp() ?? '127.0.0.1'
        ];

        $format = '%s|%s|%s|%s|%s|%s|%s|%s|%s|%s|%s|%s|%s';

        $dataHash = sprintf(
            $format,
            $ispTxnRequest['vnp_RequestId'], //1
            $ispTxnRequest['vnp_Version'], //2
            $ispTxnRequest['vnp_Command'], //3
            $ispTxnRequest['vnp_TmnCode'], //4
            $ispTxnRequest['vnp_TransactionType'], //5
            $ispTxnRequest['vnp_TxnRef'], //6
            $ispTxnRequest['vnp_Amount'], //7
            $ispTxnRequest['vnp_TransactionNo'],  //8
            $ispTxnRequest['vnp_TransactionDate'], //9
            $ispTxnRequest['vnp_CreateBy'], //10
            $ispTxnRequest['vnp_CreateDate'], //11
            $ispTxnRequest['vnp_IpAddr'], //12
            $ispTxnRequest['vnp_OrderInfo'] //13
        );

        $vnp_HashSecret = $this->config->getSecretKey();
        $checksum = hash_hmac('SHA512', $dataHash, $vnp_HashSecret);
        $ispTxnRequest["vnp_SecureHash"] = $checksum;
        $this->logger->info(sprintf('Req: %s', $this->serializer->serialize($ispTxnRequest)));
        $client->setHeaders(['Content-Type' => 'Application/json']);
        $client->post($this->config->getRefundApiUrl(), $this->serializer->serialize($ispTxnRequest));
        $this->logger->info(sprintf('Res: %s', $client->getBody()));
        $result = $this->serializer->unserialize($client->getBody());
        if ($result['vnp_ResponseCode'] == 00) {
            $this->_importRefundResultToPayment($result, $payment, $canRefundMore);
            $this->logger->info('SUCCESS');
            return true;
        } else {
            throw new LocalizedException($this->getRefundDescriptionByCode($result['vnp_ResponseCode']));
        }
    }

    /**
     * @param array $result
     * @param \Magento\Sales\Model\Order\Payment $payment
     * @param bool $canRefundMore
     * @return void
     * @throws LocalizedException
     */
    protected function _importRefundResultToPayment($result, $payment, $canRefundMore)
    {
        $payment->setTransactionId(
            $result['vnp_TransactionNo']
        )->setIsTransactionClosed(
            1 // refund initiated by merchant
        )->setShouldCloseParentTransaction(
            !$canRefundMore
        );
        $this->importPaymentInfo($result, $payment);
    }

    /**
     * @param $result
     * @param \Magento\Sales\Model\Order\Payment $payment
     * @return Checkout
     * @throws LocalizedException
     */
    public function importPaymentInfo($result, $payment)
    {
        $payment->setAdditionalInformation($result);

        return $this;
    }

    /**
     * @param  string $responseCode
     * @return string
     */
    public function getResponseDescription($responseCode)
    {
        if (isset($this->_vnpResponseCode[$responseCode])) {
            return __($this->_vnpResponseCode[$responseCode]);
        }
        return __('Transaction failed - Unknown error.');
    }

    /**
     * @param  string|int $code
     * @return \Magento\Framework\Phrase|mixed
     */
    public function getRefundDescriptionByCode($code)
    {
        return __($this->_refundResponseCode[$code]) ?? __('Unknown error');
    }
}

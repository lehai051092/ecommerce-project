<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Helper;

use Exception;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\DataObject;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Sales\Api\RefundOrderInterface;
use Magento\Sales\Model\Order\CreditmemoFactory;
use Magento\Sales\Model\Order\Invoice;
use Magento\Sales\Model\ResourceModel\Order\Collection as OrderCollection;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Magento\Sales\Model\Service\CreditmemoService;
use Magento\Store\Model\ScopeInterface;
use Sway\DoveExpressShipping\Model\ResourceModel\History\Collection as HistoryCollection;
use Sway\DoveExpressShipping\Model\ResourceModel\History\CollectionFactory as HistoryCollectionFactory;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\Collection as PickupLocationCollection;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory as PickupLocationCollectionFactory;
use Webkul\Marketplace\Model\ResourceModel\Orders\Collection;
use Webkul\Marketplace\Model\ResourceModel\Orders\CollectionFactory as MarketplaceOrdersCollectionFactory;

class DoveExpressConfig extends AbstractHelper
{
    /**
     * @var DoveExpressCheckPriceConfig
     */
    protected DoveExpressCheckPriceConfig $checkPriceConfig;

    /**
     * @var DoveExpressCreateBillConfig
     */
    protected DoveExpressCreateBillConfig $createBillConfig;

    /**
     * @var DoveExpressCancelBillConfig
     */
    protected DoveExpressCancelBillConfig $cancelBillConfig;

    /**
     * @var DoveExpressEditBillConfig
     */
    protected DoveExpressEditBillConfig $editBillConfig;

    /**
     * @var DoveExpressTrackingBillConfig
     */
    protected DoveExpressTrackingBillConfig $trackingBillConfig;

    /**
     * @var DoveExpressCustomerReceivedConfig
     */
    protected DoveExpressCustomerReceivedConfig $customerReceivedConfig;

    /**
     * @var HistoryCollectionFactory
     */
    protected HistoryCollectionFactory $historyCollectionFactory;

    /**
     * @var PickupLocationCollectionFactory
     */
    protected PickupLocationCollectionFactory $pickupLocationCollectionFactory;

    /**
     * @var OrderCollectionFactory
     */
    protected OrderCollectionFactory $orderCollectionFactory;

    /**
     * @var MarketplaceOrdersCollectionFactory
     */
    protected MarketplaceOrdersCollectionFactory $mkpOrderCollectionFactory;

    /**
     * @var Invoice
     */
    protected Invoice $invoice;

    /**
     * @var CreditmemoFactory
     */
    protected CreditmemoFactory $creditmemoFactory;

    /**
     * @var CreditmemoService
     */
    protected CreditmemoService $creditmemoService;

    /**
     * @var RefundOrderInterface
     */
    protected RefundOrderInterface $refundOrder;

    /**
     * @var DateTime
     */
    private $dateTime;

    /**
     * DoveExpressConfig constructor.
     * @param Context $context
     * @param DoveExpressCheckPriceConfig $checkPriceConfig
     * @param DoveExpressCreateBillConfig $createBillConfig
     * @param DoveExpressCancelBillConfig $cancelBillConfig
     * @param DoveExpressEditBillConfig $editBillConfig
     * @param DoveExpressTrackingBillConfig $trackingBillConfig
     * @param DoveExpressCustomerReceivedConfig $customerReceivedConfig
     * @param HistoryCollectionFactory $historyCollectionFactory
     * @param PickupLocationCollectionFactory $pickupLocationCollectionFactory
     * @param OrderCollectionFactory $orderCollectionFactory
     * @param RefundOrderInterface $refundOrder
     * @param Invoice $invoice
     * @param CreditmemoFactory $creditmemoFactory
     * @param CreditmemoService $creditmemoService
     * @param DateTime $dateTime
     */
    public function __construct(
        Context $context,
        DoveExpressCheckPriceConfig $checkPriceConfig,
        DoveExpressCreateBillConfig $createBillConfig,
        DoveExpressCancelBillConfig $cancelBillConfig,
        DoveExpressEditBillConfig $editBillConfig,
        DoveExpressTrackingBillConfig $trackingBillConfig,
        DoveExpressCustomerReceivedConfig $customerReceivedConfig,
        HistoryCollectionFactory $historyCollectionFactory,
        PickupLocationCollectionFactory $pickupLocationCollectionFactory,
        OrderCollectionFactory $orderCollectionFactory,
        MarketplaceOrdersCollectionFactory $mkpOrderCollectionFactory,
        RefundOrderInterface $refundOrder,
        Invoice $invoice,
        CreditmemoFactory $creditmemoFactory,
        CreditmemoService $creditmemoService,
        DateTime $dateTime
    ) {
        parent::__construct($context);
        $this->checkPriceConfig = $checkPriceConfig;
        $this->createBillConfig = $createBillConfig;
        $this->cancelBillConfig = $cancelBillConfig;
        $this->editBillConfig = $editBillConfig;
        $this->trackingBillConfig = $trackingBillConfig;
        $this->customerReceivedConfig = $customerReceivedConfig;
        $this->historyCollectionFactory = $historyCollectionFactory;
        $this->pickupLocationCollectionFactory = $pickupLocationCollectionFactory;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->mkpOrderCollectionFactory = $mkpOrderCollectionFactory;
        $this->refundOrder = $refundOrder;
        $this->invoice = $invoice;
        $this->creditmemoFactory = $creditmemoFactory;
        $this->creditmemoService = $creditmemoService;
        $this->dateTime = $dateTime;
    }

    /**
     * @param $key
     * @param null $storeId
     * @return mixed
     */
    protected function getConfig($key, $storeId = null)
    {
        $key = 'carriers/dove_express_config/' . $key;
        return $this->scopeConfig->getValue($key, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @return mixed
     */
    public function isActive()
    {
        return $this->getConfig('active_dove_express');
    }

    /**
     * @return mixed
     */
    public function getToken()
    {
        return $this->getConfig('token');
    }

    /**
     * @return mixed
     */
    public function getApiUrl()
    {
        return $this->getConfig('api_url');
    }

    /**
     * @return mixed
     */
    public function getDisableSslVerification()
    {
        return $this->getConfig('disable_ssl_verification');
    }

    /**
     * @return DoveExpressCheckPriceConfig
     */
    public function getCheckPriceConfig()
    {
        return $this->checkPriceConfig;
    }

    /**
     * @return DoveExpressCreateBillConfig
     */
    public function getCreateBillConfig()
    {
        return $this->createBillConfig;
    }

    /**
     * @return DoveExpressCancelBillConfig
     */
    public function getCancelBillConfig()
    {
        return $this->cancelBillConfig;
    }

    /**
     * @return DoveExpressEditBillConfig
     */
    public function getEditBillConfig()
    {
        return $this->editBillConfig;
    }

    /**
     * @return DoveExpressTrackingBillConfig
     */
    public function getTrackingBillConfig()
    {
        return $this->trackingBillConfig;
    }

    /**
     * @return DoveExpressCustomerReceivedConfig
     */
    public function getCustomerReceivedConfig()
    {
        return $this->customerReceivedConfig;
    }

    /**
     * @param array $data
     * @return array
     */
    public function getEditData(array $data)
    {
        return [
            'C_BILL' => $data['c_bill'],
            'C_TENKH' => $data['C_TENKH'],
            'C_TELGUI' => $data['C_TELGUI'],
            'C_DIACHIGUI' => $data['C_DIACHIGUI'],
            'FK_QUANHUYENGUI' => $data['FK_QUANHUYENGUI'],
            'C_NGUOINHAN' => $data['C_NGUOINHAN'],
            'C_TELNHAN' => $data['C_TELNHAN'],
            'C_DIACHINHAN' => $data['C_DIACHINHAN'],
            'FK_QUANHUYEN' => $data['FK_QUANHUYEN'],
            'C_BILL_KH' => $data['C_BILL_KH'],
            'C_KHOILUONG' => $data['C_KHOILUONG'],
            'C_GHICHUBATBUOC' => $data['C_GHICHUBATBUOC'],
            'C_NOIDUNG' => $data['C_NOIDUNG'],
            'C_TIENTHUHO' => $data['C_TIENTHUHO'],
            'C_GIATRIHANGHOA' => $data['C_GIATRIHANGHOA'],
            'C_HINHTHUCTT' => $data['C_HINHTHUCTT'],
        ];
    }

    /**
     * @param string $str
     * @param string $delimiter
     * @return string
     */
    public function createSlug(string $str, string $delimiter = '_'): string
    {
        return strtolower(
            trim(
                preg_replace(
                    '/[\s-]+/', $delimiter,
                    preg_replace(
                        '/[^A-Za-z0-9-]+/',
                        $delimiter,
                        preg_replace(
                            '/[&]/',
                            'and',
                            preg_replace(
                                '/[\']/',
                                '',
                                iconv(
                                    'UTF-8',
                                    'ASCII//TRANSLIT',
                                    $str
                                )
                            )
                        )
                    )
                ),
                $delimiter
            )
        );
    }

    /**
     * @return HistoryCollection
     */
    public function getHistoryCollection()
    {
        return $this->historyCollectionFactory->create();
    }

    /**
     * @return PickupLocationCollection
     */
    public function getPickupLocationCollection()
    {
        return $this->pickupLocationCollectionFactory->create();
    }

    /**
     * @return OrderCollection
     */
    public function getOrderCollection()
    {
        return $this->orderCollectionFactory->create();
    }

    /**
     * @return Collection
     */
    public function getMkpOrderCollection()
    {
        return $this->mkpOrderCollectionFactory->create();
    }

    /**
     * @param  $order
     * @throws Exception
     */
    public function refundOnline($order)
    {
        $invoices = $order->getInvoiceCollection();

        foreach ($invoices as $invoice) {
            $invoice = $this->invoice->loadByIncrementId($invoice->getIncrementId());
            $creditMemo = $this->creditmemoFactory->createByOrder($order);

            // Don't set invoice if you want to do offline refund
            $creditMemo->setInvoice($invoice);
            $creditMemo->setCustomerNote((string)__('Your Order %1 has been Refunded back in your account', $order->getIncrementId()));
            $creditMemo->setCustomerNoteNotify(true);
            $creditMemo->addComment(__('Order has been Refunded'));
            $creditMemo->collectTotals();

            $order->addCommentToStatusHistory(__('Order has been Refunded Successfully'));

            $this->creditmemoService->refund($creditMemo);
        }
    }

    /**
     * @param $order
     * @throws Exception
     */
    public function refund($order)
    {
        if ($order->getPayment()->getMethod() === 'vnpay') {
            $this->refundOnline($order);
        } else {
            $this->refundOrder->execute($order->getEntityId(), [], true);
        }
    }

    /**
     * @param $orderId
     * @return DataObject
     */
    public function getOrderById($orderId)
    {
        return $this->getOrderCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('entity_id', $orderId)
            ->getFirstItem();
    }

    /**
     * @param $historyId
     * @return DataObject
     */
    public function getHistoryById($historyId)
    {
        return $this->getHistoryCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('history_id', $historyId)
            ->getFirstItem();
    }

    /**
     * @return DateTime
     */
    public function getDateTime(): DateTime
    {
        return $this->dateTime;
    }

    /**
     * Handle Save Expire Period
     * @param $order
     * @throws Exception
     */
    public function handleSaveExpirePeriod($order)
    {
        if (!$order->getData('customer_confirm_expire_date')) {
            $timeStamp = $this->getDateTime()->timestamp($this->getCustomerReceivedConfig()->getExprirePeriod());
            $expireDate = $this->getDateTime()->gmtDate('Y-m-d H:i:s', $timeStamp);
            $order->setData('customer_confirm_expire_date', $expireDate);
            $order->setData('is_customer_received', false);
        }
    }

    /**
     * @param $orderId
     * @return DataObject
     */
    public function getMkpOrderByOrderId($orderId)
    {
        return $this->getMkpOrderCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('order_id', $orderId)
            ->getFirstItem();
    }

    /**
     * @param $key
     * @param $storeId
     * @return mixed
     */
    public function getConfigValue($key,$storeId = null)
    {
        return $this->scopeConfig->getValue($key, ScopeInterface::SCOPE_STORE, $storeId);

    }
}

<?php

namespace Sway\Sales\Block\Order;

use Magento\Catalog\Helper\Image as MagentoImageHelper;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\ObjectManager;
use Magento\Review\Model\ResourceModel\Review\CollectionFactory as ReviewCollectionFactory;
use Magento\Sales\Block\Order\History as MagentoOrderHistory;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactoryInterface;
use Sway\Checkout\Helper\Data as SwayCheckoutHelper;
use Webkul\Marketplace\Helper\Data as MarketPlaceData;

/**
 * Class Sway\Sales\Block\Order\History
 */
class History extends MagentoOrderHistory
{
    const ORDER_COMPLETE_STATE = ['complete',"closed"];
    /**
     * @var SwayCheckoutHelper
     */
    protected $swayCheckoutHelper;

    /**
     * @var MarketPlaceData
     */
    protected $marketPlaceHelper;

    /**
     * @var MagentoImageHelper
     */
    protected $magentoImageHelper;

    /**
     * @var \Magento\Sales\Helper\Reorder
     */
    protected $reorderHelper;
    /**
     * @var ReviewCollectionFactory
     */
    protected $reviewCollectionFactory;

    /**
     * @var \Magento\Sales\Model\Config\Source\Order\Status
     */
    protected $orderStatus;

    /**
     * @var \Magento\Framework\App\Request\Http
     */
    protected $request;

    /**
     * @var \Magento\Sales\Model\ResourceModel\Order\CollectionFactory
     */
    protected $orderCollectionFactory;

    /**
     * @var \Magento\Framework\UrlInterface
     */
    protected $_urlInterface;

    /**
     * @param SwayCheckoutHelper $swayCheckoutHelper
     * @param MarketPlaceData $marketPlaceHelper
     * @param MagentoImageHelper $magentoImageHelper
     * @param \Magento\Framework\View\Element\Template\Context $context
     * @param \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory
     * @param \Magento\Customer\Model\Session $customerSession
     * @param \Magento\Sales\Model\Order\Config $orderConfig
     * @param \Magento\Sales\Helper\Reorder $reorderHelper
     * @param ReviewCollectionFactory $reviewCollectionFactory
     * @param SessionFactory $customerSession
     * @param \Magento\Sales\Model\Config\Source\Order\Status $orderStatus
     * @param \Magento\Framework\App\Request\Http $request
     * @param \Magento\Framework\UrlInterface $urlInterface
     * @param array $data
     */
    public function __construct(
        SwayCheckoutHelper $swayCheckoutHelper,
        MarketPlaceData $marketPlaceHelper,
        MagentoImageHelper $magentoImageHelper,
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory,
        \Magento\Customer\Model\Session $customerSession,
        \Magento\Sales\Model\Order\Config $orderConfig,
        \Magento\Sales\Helper\Reorder $reorderHelper,
        ReviewCollectionFactory $reviewCollectionFactory,
        \Magento\Sales\Model\Config\Source\Order\Status $orderStatus,
        \Magento\Framework\App\Request\Http $request,
        \Magento\Framework\UrlInterface $urlInterface,
        array $data = []
    )
    {
        $this->swayCheckoutHelper = $swayCheckoutHelper;
        $this->marketPlaceHelper = $marketPlaceHelper;
        $this->magentoImageHelper = $magentoImageHelper;
        $this->reorderHelper = $reorderHelper;
        $this->reviewCollectionFactory = $reviewCollectionFactory;
        $this->orderStatus = $orderStatus;
        $this->request = $request;
        $this->_urlInterface = $urlInterface;
        parent::__construct($context, $orderCollectionFactory, $customerSession, $orderConfig, $data);
    }

    public function getSwayCheckoutHelper()
    {
        return $this->swayCheckoutHelper;
    }

    public function getMarketPlaceHelper()
    {
        return $this->marketPlaceHelper;
    }

    public function getMagentoImageHelper()
    {
        return $this->magentoImageHelper;
    }

    /**
     * @param $orderId
     * @return bool
     */
    public function canReorder($orderId)
    {
        return $this->reorderHelper->canReorder($orderId);
    }
    public function canShowReview($order)
    {
        if (!in_array($order->getState(),self::ORDER_COMPLETE_STATE)
            || !$order->getData("is_customer_received")) {
            return false;
        }
        $products = [];
        $customerId = $this->getCustomer()->getId();
        foreach($order->getAllItems() as $item) {
            $products[$item->getProductId()] = $item->getProductId();
        }
        $rating = $this->reviewCollectionFactory->create();
        $collectionReview = $rating->addFieldToSelect('entity_pk_value')
            ->addFieldToFilter('entity_pk_value',['in'=>array_keys($products)])
            ->addFieldToFilter('customer_id',$customerId);
        if ($collectionReview->count() > 0) {
            return false;
        }
        return true;
    }
    public function getCustomer()
    {
        return $this->_customerSession->getCustomer();
    }

    public function getAllOrderStatus()
    {
        return $this->orderStatus->toOptionArray();
    }

    public function getOrderStatusURL($statusVal)
    {
        $link = $this->getHistoryPageURL();
        $paramsData = $this->request->getParams();
        if (count($paramsData)) {
            $link .= "?";
            /* Page Number */
            if (isset($paramsData['p'])) {
                $link .= "p=" . $paramsData['p'] . "&";
            }
            /* Page Limit Number */
            if (isset($paramsData['limit'])) {
                $link .= "limit=" . $paramsData['limit'] . "&";
            }
            $link .= "status=" . $statusVal . "&";
        } else {
            $link .= "?";
            $link .= "status=" . $statusVal . "&";
        }
        $link = rtrim(rtrim($link, "&"), "?");
        return $link;
    }

    public function getHistoryPageURL()
    {
        return $this->_storeManager->getStore()->getUrl("sales/order/history");
    }

    /**
     * Get customer orders
     *
     * @return bool|\Magento\Sales\Model\ResourceModel\Order\Collection
     */
    public function getOrders()
    {

        /* Get order status */
        $orderStatus = $this->request->getParam('status');
        if (!$orderStatus) {
            $orderStatus = $this->_orderConfig->getVisibleOnFrontStatuses();
        } else {
            $orderStatus = [];
            $orderStatus[] = $this->request->getParam('status');
        }

        /* Get Customer id */
        if (!($customerId = $this->_customerSession->getCustomerId())) {
            return false;
        }

        /* Get order data */
        if (!$this->orders) {
            $this->orders = $this->getOrderCollectionFactory()->create($customerId)->addFieldToSelect(
                '*'
            )->addFieldToFilter(
                'status',
                ['in' => $orderStatus]
            )->setOrder(
                'created_at',
                'desc'
            );
        }
        return $this->orders;
    }

    /**
     * Provide order collection factory
     *
     * @return CollectionFactoryInterface
     * @deprecated 100.1.1
     */
    private function getOrderCollectionFactory()
    {
        if ($this->orderCollectionFactory === null) {
            $this->orderCollectionFactory = ObjectManager::getInstance()->get(CollectionFactoryInterface::class);
        }
        return $this->orderCollectionFactory;
    }

    public function getCurrentURL()
    {
        return $this->_urlInterface->getCurrentUrl();
    }
}

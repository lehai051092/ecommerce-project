<?php
declare(strict_types=1);

namespace Sway\VNPAY\Controller;

use Magento\Checkout\Model\Session;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Result\PageFactory;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;
use Sway\VNPAY\Helper\Config;
use Sway\VNPAY\Logger\Logger;
use Sway\VNPAY\Model\Checkout;

/**
 * Class Sway\VNPAY\Controller\Order
 */
abstract class Order implements ActionInterface
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var Json
     */
    protected $jsonFac;

    /**
     * @var Checkout
     */
    protected $checkout;

    /**
     * @var OrderRepositoryInterface
     */
    protected $orderRepository;

    /**
     * @var RequestInterface
     */
    protected $request;

    /**
     * @var \Sway\VNPAY\Logger\Logger
     */
    protected $logger;

    /**
     * @var \Magento\Sales\Api\Data\OrderInterface
     */
    protected $order;

    /**
     * @var \Magento\Framework\Message\ManagerInterface
     */
    protected $messageManager;

    /**
     * @var Config
     */
    protected $config;

    /**
     * @var RedirectFactory
     */
    protected $redirectFactory;

    /**
     * @var \Magento\Checkout\Model\Session
     */
    protected $checkoutSession;

    /**
     * @var \Magento\Sales\Model\ResourceModel\Order\CollectionFactory
     */
    protected $orderCollectionFactory;

    /**
     * @var SessionFactory
     */
    protected $customerSessionFactory;

    /**
     * @var \Magento\Framework\UrlInterface
     */
    protected $urlInterface;

    /**
     * @param UrlInterface $urlInterface
     * @param SessionFactory $customerSessionFactory
     * @param Session $checkoutSession
     * @param RedirectFactory $redirectFactory
     * @param ManagerInterface $messageManager
     * @param RequestInterface $request
     * @param PageFactory $resultPageFactory
     * @param Json $json
     * @param CollectionFactory $orderCollectionFactory
     * @param OrderRepositoryInterface $orderRepository
     * @param OrderInterface $order
     * @param Checkout $checkout
     * @param Config $config
     * @param Logger $logger
     */
    public function __construct(
        \Magento\Framework\UrlInterface $urlInterface,
        \Magento\Customer\Model\SessionFactory $customerSessionFactory,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Framework\Controller\Result\RedirectFactory $redirectFactory,
        \Magento\Framework\Message\ManagerInterface $messageManager,
        RequestInterface         $request,
        PageFactory              $resultPageFactory,
        Json                     $json,
        \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory,
        OrderRepositoryInterface $orderRepository,
        \Magento\Sales\Api\Data\OrderInterface $order,
        Checkout                 $checkout,
        \Sway\VNPAY\Helper\Config $config,
        \Sway\VNPAY\Logger\Logger $logger
    ) {
        $this->urlInterface = $urlInterface;
        $this->customerSessionFactory = $customerSessionFactory;
        $this->checkoutSession = $checkoutSession;
        $this->redirectFactory = $redirectFactory;
        $this->messageManager = $messageManager;
        $this->request = $request;
        $this->resultPageFactory = $resultPageFactory;
        $this->jsonFac = $json;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->orderRepository = $orderRepository;
        $this->order = $order;
        $this->checkout = $checkout;
        $this->config = $config;
        $this->logger = $logger;
    }
}

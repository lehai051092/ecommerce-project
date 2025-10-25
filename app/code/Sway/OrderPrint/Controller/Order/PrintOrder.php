<?php
namespace Sway\OrderPrint\Controller\Order;

use Magento\Framework\App\Action\Context;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\App\Action\Action;

class PrintOrder extends Action
{
    protected $orderRepository;
    protected $resultPageFactory;

    public function __construct(
        Context $context,
        OrderRepositoryInterface $orderRepository,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->orderRepository = $orderRepository;
        $this->resultPageFactory = $resultPageFactory;
    }

    public function execute()
    {
        $orderId = $this->getRequest()->getParam('order_id');
        $order = $this->orderRepository->get($orderId);
        $resultPage = $this->resultPageFactory->create();
        $resultPage->getConfig()->getTitle()->set(__('Order #') . $order->getIncrementId());

        return $resultPage;
    }
}

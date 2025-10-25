<?php
declare(strict_types=1);

namespace Sway\AdvancedPermissions\Observer\Admin;

use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Api\CreditmemoRepositoryInterface;
use Magento\Sales\Api\InvoiceRepositoryInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Magento\Sales\Api\TransactionRepositoryInterface;
use Sway\AdvancedPermissions\Helper\Data;

/**
 * Class Sway\AdvancedPermissions\Observer\Admin\ActionPredispatchObserver
 */
class ActionPredispatchOrderObserver implements ObserverInterface
{
    /**
     * @var \Magento\Sales\Api\OrderRepositoryInterface
     */
    private $orderRepository;

    /**
     * @var \Sway\AdvancedPermissions\Helper\Data
     */
    private $helper;

    /**
     * @var \Magento\Sales\Api\InvoiceRepositoryInterface
     */
    private $invoiceRepository;

    /**
     * @var TransactionRepositoryInterface
     */
    private $transactionRepository;

    /**
     * @var \Magento\Sales\Api\CreditmemoRepositoryInterface
     */
    private $creditmemoRepository;

    /**
     * @param OrderRepositoryInterface $orderRepository
     * @param InvoiceRepositoryInterface $invoiceRepository
     * @param TransactionRepositoryInterface $transactionRepository
     * @param CreditmemoRepositoryInterface $creditmemoRepository
     * @param Data $helper
     */
    public function __construct(
        \Magento\Sales\Api\OrderRepositoryInterface $orderRepository,
        \Magento\Sales\Api\InvoiceRepositoryInterface $invoiceRepository,
        \Magento\Sales\Api\TransactionRepositoryInterface $transactionRepository,
        \Magento\Sales\Api\CreditmemoRepositoryInterface $creditmemoRepository,
        \Sway\AdvancedPermissions\Helper\Data $helper
    ) {
        $this->orderRepository = $orderRepository;
        $this->invoiceRepository = $invoiceRepository;
        $this->transactionRepository = $transactionRepository;
        $this->creditmemoRepository = $creditmemoRepository;
        $this->helper = $helper;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        /** @var RequestInterface $request */
        $request = $observer->getRequest();
        $orderId = 0;

        if ($request->getControllerName() == 'order' && $request->getActionName() == 'view') {
            $orderId = $request->getParam('order_id');
        }

        if ($request->getControllerName() == 'invoice' && $request->getActionName() == 'view') {
            $id = $request->getParam('invoice_id');
            $orderId = $this->invoiceRepository->get($id)->getOrderId();
        }

        if ($request->getControllerName() == 'creditmemo' && $request->getActionName() == 'view') {
            $id = $request->getParam('creditmemo_id');
            $orderId = $this->creditmemoRepository->get($id)->getOrderId();
        }

        if ($request->getControllerName() == 'transactions' && $request->getActionName() == 'view') {
            $id = $request->getParam('txn_id');
            $orderId = $this->transactionRepository->get($id)->getOrderId();
        }
        if (!$orderId) {
            return;
        }
        $currentAdminId = $this->helper->getCurrentUserId();
        $order = $this->orderRepository->get($orderId);
        if (!$this->helper->isAllowed(Data::RESOURCE_ACCESS_ALL_ORDER) &&
            $order->getAgencyId() !== $currentAdminId
        ) {
            $this->helper->redirectHome();
        }
    }
}

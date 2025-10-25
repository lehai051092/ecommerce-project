<?php

namespace Sway\Sales\Controller\Adminhtml\Order;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\HttpPostActionInterface as HttpPostActionInterface;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\Result\RawFactory;
use Magento\Framework\Registry;
use Magento\Framework\Translate\InlineInterface;
use Magento\Framework\View\Result\LayoutFactory;
use Magento\Framework\View\Result\PageFactory;
use Magento\Sales\Api\OrderManagementInterface;
use Magento\Sales\Api\OrderRepositoryInterface;
use Psr\Log\LoggerInterface;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;
use Sway\Marketplace\Model\Rest\Common\ApiDove;
use Webkul\Marketplace\Helper\Data as WkHelper;
use Webkul\Marketplace\Model\OrdersFactory as MpOrdersModel;

class Delivering  extends \Magento\Sales\Controller\Adminhtml\Order
{
    protected $context;
    protected $mpOrdersModel;
    const ADMIN_RESOURCE = 'Magento_Sales::sales_order';

    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        Registry $coreRegistry,
        FileFactory $fileFactory,
        InlineInterface $translateInline,
        PageFactory $resultPageFactory,
        JsonFactory $resultJsonFactory,
        LayoutFactory $resultLayoutFactory,
        RawFactory $resultRawFactory,
        OrderManagementInterface $orderManagement,
        OrderRepositoryInterface $orderRepository,
        MpOrdersModel $mpOrdersModel,
        LoggerInterface $logger
    )
    {
        parent::__construct(
            $context,
            $coreRegistry,
            $fileFactory,
            $translateInline,
            $resultPageFactory,
            $resultJsonFactory,
            $resultLayoutFactory,
            $resultRawFactory,
            $orderManagement,
            $orderRepository,
            $logger
        );
        $this->mpOrdersModel = $mpOrdersModel;
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\Result\Redirect|\Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {

        $resultRedirect = $this->resultRedirectFactory->create();
        $order = $this->_initOrder();
        if ($order) {
            try {

                $mkOrderCollection = $this->mpOrdersModel->create()
                    ->getCollection()
                    ->addFieldToFilter(
                        'order_id',
                        ['eq' => $order->getId()]
                    )->getFirstItem();
                $mkOrderCollection->setData("order_status", "delivering");
                $mkOrderCollection->save();
                $order->setStatus("delivering");
                $order->setState("processing");
                $order->save();
                $this->messageManager->addSuccessMessage(__('Order ID %1 đang giao hàng', $order->getIncrementId()));
            } catch (\Magento\Framework\Exception\LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Đã có lỗi xảy ra, vui lòng check logs'));
                $this->_objectManager->get(\Psr\Log\LoggerInterface::class)->critical($e);
            }
            return $resultRedirect->setPath('sales/order/view', ['order_id' => $order->getId()]);
        }
        return $resultRedirect->setPath('sales/*/');
    }
}

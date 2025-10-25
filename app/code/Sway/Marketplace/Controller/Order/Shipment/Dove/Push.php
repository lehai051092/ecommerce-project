<?php
declare(strict_types=1);

namespace Sway\Marketplace\Controller\Order\Shipment\Dove;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Registry;
use Magento\Sales\Api\OrderRepositoryInterface;
use Sway\Checkout\Const\OrderStatus as ConstOrderStatus;
use Magento\Quote\Model\QuoteFactory;
use Sway\Marketplace\Model\Rest\Common\ApiDove;
use Webkul\Marketplace\Helper\Data as WkHelper;
use Webkul\Marketplace\Model\OrdersFactory as MpOrdersModel;

class Push extends Action
{
    const STATUS_WAITING_DELIVERY = 'waiting_delivery';
    /**
     * @var OrderRepositoryInterface
     */
    protected $orderRepository;
    /**
     * @var
     */
    protected $helperData;
    /**
     * @var MpOrdersModel
     */
    protected $mpOrdersModel;
    /**
     * @var ApiDove
     */
    protected $restApiDove;
    /**
     * @var Registry
     */
    protected $coreRegistry;
    /**
     * @var QuoteFactory
     */
    protected $quoteFactory;
    /**
     * @var WkHelper
     */
    protected $wkHelper;

    public function __construct(
        Context                  $context,
        OrderRepositoryInterface $orderRepository,
        Registry                 $coreRegistry,
        WkHelper                 $wkHelper,
        ApiDove                  $restApiDove,
        QuoteFactory             $quoteFactory,
        MpOrdersModel $mpOrdersModel
    ) {
        parent::__construct($context);
        $this->orderRepository = $orderRepository;
        $this->coreRegistry = $coreRegistry;
        $this->wkHelper = $wkHelper;
        $this->restApiDove = $restApiDove;
        $this->quoteFactory = $quoteFactory;
        $this->mpOrdersModel = $mpOrdersModel;
    }

    /**
     * @throws LocalizedException
     */
    public function execute()
    {

        $isPartner = $this->wkHelper->isSeller();
        if ($isPartner != 1) {
            return $this->resultRedirectFactory->create()->setPath(
                'marketplace/account/becomeseller',
                ['_secure' => $this->getRequest()->isSecure()]
            );
        }
        if ($order = $this->_initOrder()) {
            if ($order->canShip()) {
                $mkOrderCollection = $this->mpOrdersModel->create()
                    ->getCollection()
                    ->addFieldToFilter(
                        'order_id',
                        ['eq' => $order->getId()]
                    )->getFirstItem();
                $mkOrderCollection->setData("order_status", self::STATUS_WAITING_DELIVERY);
                $order->setStatus( self::STATUS_WAITING_DELIVERY);
                $order->setState(ConstOrderStatus::STATES_PROCESSING);
                $mkOrderCollection->save();
                $order->save();
                $this->messageManager->addSuccess(
                    __('Đã thông báo cho bên vận chuyển')
                );
            } else {
                $this->messageManager->addErrorMessage(
                    __('Không thể giao đơn hàng này, vui lòng kiểm tra lại')
                );
            }
            return $this->resultRedirectFactory->create()->setPath(
                'marketplace/order/view',
                [
                    'id' => $order->getEntityId(),
                    '_secure' => $this->getRequest()->isSecure(),
                ]
            );
        } else {
            return $this->resultRedirectFactory->create()->setPath(
                '*/*/history',
                ['_secure' => $this->getRequest()->isSecure()]
            );
        }
    }

    protected function _initOrder()
    {
        $id = $this->getRequest()->getParam('id');
        $order = $this->orderRepository->get($id);
        $this->coreRegistry->register('sales_order', $order);
        $this->coreRegistry->register('current_order', $order);

        return $order;
    }


}

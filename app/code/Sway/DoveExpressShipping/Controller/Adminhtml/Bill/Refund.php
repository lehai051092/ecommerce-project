<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Controller\Adminhtml\Bill;

use Exception;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Exception\LocalizedException;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;

class Refund extends Action
{
    /**
     * @var DoveExpressConfig
     */
    protected DoveExpressConfig $doveExpressConfig;

    /**
     * Refund constructor.
     * @param Context $context
     * @param DoveExpressConfig $doveExpressConfig
     */
    public function __construct(
        Context $context,
        DoveExpressConfig $doveExpressConfig
    ) {
        parent::__construct($context);
        $this->doveExpressConfig = $doveExpressConfig;
    }

    /**
     * Refund order
     *
     * @return Redirect
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();

        if (!$this->isValidPostRequest()) {
            $this->messageManager->addErrorMessage(__('You have not refunded the item.'));
            return $resultRedirect->setPath('sway_dove_express_shipping/*/');
        }

        $idsSelected = $this->getRequest()->getParam('selected');
        if ($idsSelected && count($idsSelected) > 0) {
            foreach ($idsSelected as $id) {
                $history = $this->doveExpressConfig->getHistoryById($id);
                if ($history) {
                    $order = $this->doveExpressConfig->getOrderById($history->getData('order_id'));
                    if ($order) {
                        try {
                            $this->doveExpressConfig->refund($order);
                            $this->messageManager->addSuccessMessage(__('You refunded the order.'));
                        } catch (LocalizedException $e) {
                            $this->messageManager->addErrorMessage($e->getMessage());
                        } catch (Exception $e) {
                            $this->messageManager->addErrorMessage(__('You have not refunded the item.'));
                        }
                    }
                }
            }
        }

        return $resultRedirect->setPath('sway_dove_express_shipping/*/');
    }

    /**
     * @return bool
     */
    protected function isValidPostRequest()
    {
        $formKeyIsValid = $this->_formKeyValidator->validate($this->getRequest());
        $isPost = $this->getRequest()->isPost();
        return ($formKeyIsValid && $isPost);
    }
}

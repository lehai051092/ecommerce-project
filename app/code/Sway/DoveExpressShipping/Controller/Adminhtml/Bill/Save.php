<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Controller\Adminhtml\Bill;

use Exception;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Backend\Model\View\Result\Redirect;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Exception\LocalizedException;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\DoveExpressShipping\Model\HistoryFactory;
use Sway\DoveExpressShipping\Model\Rest\Common\BillEdit;

class Save extends Action
{
    /**
     * @var DataPersistorInterface
     */
    protected $dataPersistor;

    /**
     * @var HistoryFactory
     */
    protected $historyFactory;

    /**
     * @var BillEdit
     */
    protected $billEdit;

    /**
     * @var DoveExpressConfig
     */
    protected $doveExpressConfig;

    /**
     * @param Context $context
     * @param DataPersistorInterface $dataPersistor
     * @param HistoryFactory $historyFactory
     * @param BillEdit $billEdit
     * @param DoveExpressConfig $doveExpressConfig
     */
    public function __construct(
        Context $context,
        DataPersistorInterface $dataPersistor,
        HistoryFactory $historyFactory,
        BillEdit $billEdit,
        DoveExpressConfig $doveExpressConfig
    ) {
        $this->dataPersistor = $dataPersistor;
        $this->historyFactory = $historyFactory;
        $this->billEdit = $billEdit;
        $this->doveExpressConfig = $doveExpressConfig;
        parent::__construct($context);
    }

    /**
     * Save action
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();

        if ($data) {
            $historyId = $this->getRequest()->getParam('history_id');

            $history = $this->historyFactory->create()->load($historyId);
            if (!$history->getId() && $historyId) {
                $this->messageManager->addErrorMessage(__('This Bill no longer exists.'));
                return $resultRedirect->setPath('*/*/');
            }

            try {
                $editData = $this->doveExpressConfig->getEditData($data);
                $response = $this->billEdit->execute($editData);

                if ($response) {
                    if ($response->status === 200) {
                        unset($editData['C_BILL']);
                        $editData['C_BILL_CHECK'] = $data['C_BILL_CHECK'];
                        $history->setData('request_data', json_encode($editData));
                        $history->save();
                        $this->messageManager->addSuccessMessage(__('You saved the Bill.'));
                        $this->dataPersistor->clear('sway_dove_express_shipping_history');
                    } else if ($response->status !== 200) {
                        throw new Exception(__($response->message));
                    } else {
                        throw new Exception(__('Something went wrong while saving the Bill.'));
                    }
                }

                if ($this->getRequest()->getParam('back')) {
                    return $resultRedirect->setPath('*/*/edit', ['history_id' => $history->getId()]);
                }
                return $resultRedirect->setPath('*/*/');
            } catch (LocalizedException $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            } catch (Exception $e) {
                $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the Bill.'));
            }

            $this->dataPersistor->set('sway_dove_express_shipping_history', $data);
            return $resultRedirect->setPath('*/*/edit', ['history_id' => $historyId]);
        }
        return $resultRedirect->setPath('*/*/');
    }
}

<?php

namespace Sway\HashTag\Controller\Adminhtml\HashTag;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Delete extends Action implements HttpGetActionInterface
{
    const MENU_ID = 'Sway_TicketForm::delete';

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * Index constructor.
     *
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);

        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     *
     * @return Page
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $model = $this->_objectManager->create('Sway\HashTag\Model\HashTag');
        $id = $this->getRequest()->getParam('id');
        if ($id) {
            $model->load($id);
            $model->delete();

            $this->messageManager->addSuccessMessage(__('HashTag has been deleted.'));
        } else {
            $this->messageManager->addSuccessMessage(__('HashTag Not Found.'));
        }

        return $resultRedirect->setPath('*/*/index');
    }

    protected function _isAllowed()
    {
        return true;
    }
}


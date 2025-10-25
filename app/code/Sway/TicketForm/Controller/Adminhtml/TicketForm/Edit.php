<?php


namespace Sway\TicketForm\Controller\Adminhtml\TicketForm;


use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Edit extends Action implements HttpGetActionInterface
{
    const MENU_ID = 'Sway_TicketForm::edit';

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
     * Load the page defined in view/adminhtml/layout/ticketform_ticketform_edit.xml
     *
     * @return Page
     */
    public function execute()
    {
        $model = $this->_objectManager->create('Sway\TicketForm\Model\TicketForm');
        $id = $this->getRequest()->getParam('id');
        if($id) {
            $model->load($id);
        }
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Sway_TicketForm::grid_list');
        $resultPage->getConfig()->getTitle()->prepend(__('Edit Ticket Form'));

        return $resultPage;
    }

    protected function _isAllowed()
    {
        return true;
    }
}


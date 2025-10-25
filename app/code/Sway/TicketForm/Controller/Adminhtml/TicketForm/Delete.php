<?php


namespace Sway\TicketForm\Controller\Adminhtml\TicketForm;


use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Delete extends Action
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
        $data = $this->getRequest()->getParams();
        try {

            $id = (int) $data['id'];
            $objectManager = $this->_objectManager->create('Sway\TicketForm\Model\TicketForm');
            if($id){
                $ticketForm = $objectManager->load($id);
                $ticketForm->delete();
            }
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(nl2br($e->getMessage()));
            return $resultRedirect->setPath('*/*/editbrand');
        }
        if ($this->getRequest()->getParam('back')) {
            $this->messageManager->addSuccessMessage(__('The Brand has been saved.'));
            return $resultRedirect->setPath('*/*/editbrand', ['entity_id' => $id, '_current' => true]);
        }

        return $resultRedirect->setPath('*/*/index');
    }

    protected function _isAllowed()
    {
        return true;
    }
}

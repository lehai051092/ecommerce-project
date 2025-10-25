<?php


namespace Sway\TicketForm\Controller\Adminhtml\TicketForm;


use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;
use Sway\TicketForm\Model\TicketForm;

class Save extends Action
{
    const MENU_ID = 'Sway_TicketForm::save';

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
        $data = $this->getRequest()->getPostValue();
        $urlKey = $this->_objectManager->create('Magento\Catalog\Model\Product\Url')->formatUrlKey($data['form_key']);
        try {

            $id = (int) $data['ticket_form_id'];
            $objectManager = $this->_objectManager->create('Sway\TicketForm\Model\TicketForm');
            if($id){
                $postdata = array(
                    'url_key' => $urlKey,
                    'answer' => $data['answer'],
                    'status' => TicketForm::PROCESSING_STATUS
                );
                $objectManager->setData($postdata)->setId($id);
                $objectManager->save();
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

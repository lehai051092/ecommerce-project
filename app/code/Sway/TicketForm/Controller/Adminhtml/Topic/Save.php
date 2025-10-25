<?php


namespace Sway\TicketForm\Controller\Adminhtml\Topic;


use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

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
            $id = isset ($data['topic_id']) && $data['topic_id'] ? (int)$data['topic_id'] : null;
            $objectManager = $this->_objectManager->create('Sway\TicketForm\Model\Topic');
            if ($id) {
                $postdata = array(
                    'name' => $data['name'],
                    'description' => $data['description'],
                );
                $objectManager->setData($postdata)->setId($id);
                $objectManager->save();
            } else {
                $postdata = [
                    'name' => $data['name'],
                    'description' => $data['description'],
                ];
                $objectManager->setData($postdata);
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

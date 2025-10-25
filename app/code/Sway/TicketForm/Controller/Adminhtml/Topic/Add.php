<?php


namespace Sway\TicketForm\Controller\Adminhtml\Topic;


use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Add extends Action implements HttpGetActionInterface
{
    const MENU_ID = 'Sway_TicketForm::add';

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
     * Load the page defined in view/adminhtml/layout/ticketform_topic_add.xml
     *
     * @return Page
     */
    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Sway_TicketForm::topic_grid_list');
        $resultPage->getConfig()->getTitle()->prepend(__('Create Topic'));

        return $resultPage;
    }

    protected function _isAllowed()
    {
        return true;
    }
}

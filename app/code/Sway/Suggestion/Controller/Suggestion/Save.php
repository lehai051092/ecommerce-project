<?php


namespace Sway\Suggestion\Controller\Suggestion;


use Magento\Customer\Helper\Session\CurrentCustomer;
use Magento\Framework\App\Action\Context;
use Sway\Suggestion\Model\SuggestionFactory;

class Save extends \Magento\Framework\App\Action\Action
{
    protected $currentCustomer;

    protected $suggestionFactory;

    /**
     * @param Context $context
     * @param TicketForm $formTicketModel
     * @param CurrentCustomer $currentCustomer
     */
    public function __construct(Context $context, SuggestionFactory $suggestionFactory, CurrentCustomer $currentCustomer)
    {
        $this->currentCustomer = $currentCustomer;
        $this->suggestionFactory = $suggestionFactory;
        parent::__construct($context);
    }


    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();
        try {
            $suggestion = $this->suggestionFactory->create();
            $suggestion->setData([
                'product_title' => $data['product_title'],
                'product_description' => $data['product_description'],
            ]);

            $suggestion->save();
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(nl2br($e->getMessage()));
        }

        $this->messageManager->addSuccessMessage(__('Đã gửi đề xuất thành công'));

        return $resultRedirect->setPath('*/*/create');
    }
}

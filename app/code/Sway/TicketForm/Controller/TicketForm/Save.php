<?php


namespace Sway\TicketForm\Controller\TicketForm;


use Magento\Customer\Helper\Session\CurrentCustomer;
use Magento\Framework\App\Action\Context;
use Magento\Framework\App\ResourceConnection;
use Sway\TicketForm\Model\TicketFormFactory;

class Save extends \Magento\Framework\App\Action\Action
{
    /**
     * @var CurrentCustomer
     */
    protected $currentCustomer;
    /**
     * @var ResourceConnection
     */
    protected $resourceConnection;
    /**
     * @var TicketForm
     */
    protected $formTicketModel;

    /**
     * @param Context $context
     * @param ResourceConnection $resourceConnection
     * @param TicketForm $formTicketModel
     * @param CurrentCustomer $currentCustomer
     */
    public function __construct(
        Context            $context,
        ResourceConnection $resourceConnection,
        TicketFormFactory         $formTicketModel,
        CurrentCustomer    $currentCustomer
    )
    {
        $this->currentCustomer = $currentCustomer;
        $this->formTicketModel = $formTicketModel;
        $this->resourceConnection = $resourceConnection;
        parent::__construct($context);
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\Result\Redirect|\Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();
        try {
            $formMode = $this->formTicketModel->create();
            $postdata = array(
                'topic_id' => $data['topic_id'],
                'name' => $data['name'],
                'description' => $data['description'],
                'customer_id' => $this->currentCustomer->getCustomerId(),
                "order_id" => array_key_exists('order_id',$data) ? $data['order_id']: null,
                "increment_id" => array_key_exists('order_increment_id',$data) ? $data['order_increment_id']: null,
            );
            $formMode->setData($postdata);
            $formMode->save();
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(nl2br($e->getMessage()));
            return $resultRedirect->setPath('*/*/index');
        }

        $this->messageManager->addSuccessMessage(__('Đã gửi câu hỏi thành công'));
        if (array_key_exists('order_id',$data)) {
            return $resultRedirect->setPath('sales/order/view', ['order_id' => $data['order_id']]);
        } else {
            return $resultRedirect->setPath('*/*/index');
        }
    }
}

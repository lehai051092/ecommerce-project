<?php

declare(strict_types=1);

namespace Sway\Marketplace\Controller\Seller;

use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\LocalizedException;
use Sway\Marketplace\Model\ResourceModel\SwaySellerFollower\CollectionFactory as SellerFollowerCollectionFactory;

class Unfollow extends Action
{
    protected $customerSession;

    protected $sellerFollowerCollectionFactory;

    protected $resultFactory;

    public function __construct(
        CustomerSession $customerSession,
        SellerFollowerCollectionFactory $sellerFollowerCollectionFactory,
        ResultFactory $resultFactory,
        Context $context
    ) {
        $this->customerSession = $customerSession;
        $this->sellerFollowerCollectionFactory = $sellerFollowerCollectionFactory;
        $this->resultFactory = $resultFactory;

        parent::__construct($context);
    }

    public function execute()
    {
        $data = $this->getRequest()->getPost();
        if (!$this->customerSession->isLoggedIn() || !$data || !isset($data['seller_id'])) {
            throw new LocalizedException(__('Request Invalid'));
        }

        $sellerFollower = $this->sellerFollowerCollectionFactory->create();
        $sellerFollower->addFieldToFilter('customer_id', ['eq' => $this->customerSession->getCustomer()->getId()])
            ->addFieldToFilter('seller_id', ['eq' => $data['seller_id']]);

        if ($sellerFollower->walk('delete')) {
            $this->messageManager->addSuccess( __('Unfollow Success'));
        }

        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        $resultRedirect->setUrl($this->_redirect->getRefererUrl());

        return $resultRedirect;
    }
}

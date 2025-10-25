<?php

declare(strict_types=1);

namespace Sway\Marketplace\Controller\Seller;

use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Stdlib\DateTime;
use Sway\Marketplace\Model\SwaySellerFollowerFactory;

class Follow extends Action
{
    protected $customerSession;

    protected $swaySellerFollowerFactory;

    protected $resultFactory;

    protected $dateTime;

    public function __construct(
        CustomerSession $customerSession,
        SwaySellerFollowerFactory $swaySellerFollowerFactory,
        ResultFactory $resultFactory,
        DateTime $dateTime,
        Context $context
    ) {
        $this->customerSession = $customerSession;
        $this->swaySellerFollowerFactory = $swaySellerFollowerFactory;
        $this->resultFactory = $resultFactory;
        $this->dateTime = $dateTime;

        parent::__construct($context);
    }

    public function execute()
    {
        $data = $this->getRequest()->getPost();
        if (!$this->customerSession->isLoggedIn() || !$data || !isset($data['seller_id'])) {
            throw new LocalizedException(__('Request Invalid'));
        }

        $sellerFollower = $this->swaySellerFollowerFactory->create();
        $sellerFollower->addData([
            'seller_id' => $data['seller_id'],
            'customer_id' => $this->customerSession->getCustomer()->getId(),
            'created_at' => $this->dateTime->formatDate(true),
            'updated_at' => $this->dateTime->formatDate(true),
        ]);

        if ($sellerFollower->save()) {
            $this->messageManager->addSuccess( __('Follow Success'));
        }

        $resultRedirect = $this->resultFactory->create(ResultFactory::TYPE_REDIRECT);
        $resultRedirect->setUrl($this->_redirect->getRefererUrl());

        return $resultRedirect;
    }
}

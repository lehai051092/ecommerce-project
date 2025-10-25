<?php

namespace Sway\Marketplace\Block\Seller;

use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\View\Element\Template;
use Sway\Marketplace\Model\ResourceModel\SwaySellerFollower\CollectionFactory as SellerFollowerCollectionFactory;
use Webkul\Marketplace\Helper\Data as MpHelper;

class Follow extends Template
{
    protected $_template = 'Sway_Marketplace::seller/follow.phtml';

    protected $customerSession;

    protected $mpHelper;

    protected $sellerFollowerCollectionFactory;

    public function __construct(
        CustomerSession $customerSession,
        MpHelper $mpHelper,
        SellerFollowerCollectionFactory $sellerFollowerCollectionFactory,
        Template\Context $context,
        array $data = []
    ) {
        $this->customerSession = $customerSession;
        $this->mpHelper = $mpHelper;
        $this->sellerFollowerCollectionFactory = $sellerFollowerCollectionFactory;
        parent::__construct($context, $data);
    }

    public function render()
    {
        return $this->_toHtml();
    }

    public function getFollowAction()
    {
        return $this->getUrl('marketplaces/seller/follow', ['_secure' => true]);
    }

    public function getUnfollowAction()
    {
        return $this->getUrl('marketplaces/seller/unfollow', ['_secure' => true]);
    }

    public function getFollowAvailable()
    {
        $customer = $this->getCustomer();
        $sellerProfile = $this->getProfileDetail();

        return $customer->getId() != $sellerProfile->getSellerId()
            && $this->checkLoggedIn()
            && !$this->getHasFollowed();
    }

    public function getHasFollowed()
    {
        $customer = $this->getCustomer();
        $sellerProfile = $this->getProfileDetail();

        $sellerFollowerCollection = $this->sellerFollowerCollectionFactory->create();

        return $sellerFollowerCollection->addFieldToFilter('customer_id', ['eq' => $customer->getId()])
            ->addFieldToFilter('seller_id', ['eq' => $sellerProfile->getSellerId()])
            ->count();
    }

    public function getProfileDetail()
    {
        $helper = $this->mpHelper;

        return $helper->getProfileDetail(MpHelper::URL_TYPE_PROFILE);
    }

    public function getCustomer()
    {
        return $this->customerSession->getCustomer();
    }

    public function checkLoggedIn()
    {
        return $this->customerSession->isLoggedIn();
    }
}

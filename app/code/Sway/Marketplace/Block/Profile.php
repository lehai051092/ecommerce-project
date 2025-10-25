<?php

namespace Sway\Marketplace\Block;

use Magento\Catalog\Model\ProductFactory;
use Magento\Customer\Model\Customer;
use Sway\Marketplace\Model\ResourceModel\SwaySellerFollower\CollectionFactory as SellerFollowerCollectionFactory;
use Webkul\Marketplace\Block\Profile as BlockProfile;
use Webkul\Marketplace\Helper\Data as MpHelper;
use Webkul\Marketplace\Model\FeedbackFactory;
use Webkul\Marketplace\Model\ResourceModel\Product\CollectionFactory;
use Webkul\Marketplace\Model\ProductFactory as MpProductModel;
use Webkul\Marketplace\Model\ResourceModel\SellerFlagReason\CollectionFactory as SellerFlagReason;

class Profile extends BlockProfile
{
    protected $sellerFollowerCollectionFactory;

    public function __construct(
        SellerFollowerCollectionFactory $sellerFollowerCollectionFactory,
        \Magento\Catalog\Block\Product\Context $context,
        \Magento\Framework\Data\Helper\PostHelper $postDataHelper,
        \Magento\Framework\Url\Helper\Data $urlHelper,
        Customer $customer,
        \Magento\Customer\Model\Session $session,
        \Magento\Framework\Stdlib\StringUtils $stringUtils,
        MpHelper $mpHelper,
        FeedbackFactory $feedbackModel,
        CollectionFactory $mpProductCollection,
        MpProductModel $mpProductModel,
        ProductFactory $productFactory,
        array $data = [],
        SellerFlagReason $reasonCollection = null,
        \Magento\Cms\Model\Template\FilterProvider $filterProvider = null
    ) {
        $this->sellerFollowerCollectionFactory = $sellerFollowerCollectionFactory;

        parent::__construct(
            $context,
            $postDataHelper,
            $urlHelper,
            $customer,
            $session,
            $stringUtils,
            $mpHelper,
            $feedbackModel,
            $mpProductCollection,
            $mpProductModel,
            $productFactory,
            $data,
            $reasonCollection,
            $filterProvider
        );
    }

    public function getFollowers()
    {
        $seller = $this->getProfileDetail();
        $collection = $this->sellerFollowerCollectionFactory->create()
            ->addFieldToFilter('seller_id', $seller->getSellerId());

        return $collection;
    }

    public function getFollowings()
    {
        $seller = $this->getProfileDetail();
        $collection = $this->sellerFollowerCollectionFactory->create()
            ->addFieldToFilter('customer_id', $seller->getSellerId());

        return $collection;
    }
}

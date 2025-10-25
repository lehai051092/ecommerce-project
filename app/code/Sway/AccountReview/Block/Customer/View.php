<?php

namespace Sway\AccountReview\Block\Customer;
use Magento\Review\Model\ResourceModel\Rating\Option\Vote\Collection as VoteCollection;
use Magento\Review\Model\ResourceModel\Rating\Option\Vote\CollectionFactory as VoteCollectionFactory;
use Magento\Review\Model\ResourceModel\Rating\Option\CollectionFactory as OptionCollectionFactory;
class View extends \Magento\Review\Block\Customer\View
{
    /**
     * @var \Sway\AdvancedReview\Model\ResourceModel\Images\CollectionFactory
     */
    protected $imageReviewCollectionFactory;
    /**
     * @var \Sway\AdvancedReview\Helper\Config
     */
    protected $configHelper;

    /**
     * @var \Sway\AdvancedReview\Helper\ImageHelper
     */
    protected $imageHelper;
    /**
     * @var \Magento\Review\Model\ResourceModel\Rating\Option\CollectionFactory
     */
    protected $_ratingCollectionF;
    /**
     * @var VoteCollectionFactory
     */
    protected $votesFactory;
    protected $_voteCollection = false;

    /**
     * @param \Magento\Catalog\Block\Product\Context $context
     * @param \Magento\Catalog\Api\ProductRepositoryInterface $productRepository
     * @param \Magento\Review\Model\ReviewFactory $reviewFactory
     * @param \Magento\Review\Model\Rating\Option\VoteFactory $voteFactory
     * @param \Magento\Review\Model\RatingFactory $ratingFactory
     * @param \Magento\Customer\Helper\Session\CurrentCustomer $currentCustomer
     * @param \Sway\AdvancedReview\Model\ResourceModel\Images\CollectionFactory $imageReviewCollectionFactory
     * @param \Sway\AdvancedReview\Helper\Config $configHelper
     * @param \Sway\AdvancedReview\Helper\ImageHelper $imageHelper
     * @param OptionCollectionFactory $ratingCollectionF
     * @param VoteCollectionFactory $votesFactory
     * @param array $data
     */
    public function __construct(
        \Magento\Catalog\Block\Product\Context $context,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Review\Model\ReviewFactory $reviewFactory,
        \Magento\Review\Model\Rating\Option\VoteFactory $voteFactory,
        \Magento\Review\Model\RatingFactory $ratingFactory,
        \Magento\Customer\Helper\Session\CurrentCustomer $currentCustomer,
        \Sway\AdvancedReview\Model\ResourceModel\Images\CollectionFactory $imageReviewCollectionFactory,
        \Sway\AdvancedReview\Helper\Config $configHelper,
        \Sway\AdvancedReview\Helper\ImageHelper $imageHelper,
        OptionCollectionFactory $ratingCollectionF,
        VoteCollectionFactory  $votesFactory,
        array $data = [])
    {
        $this->imageReviewCollectionFactory = $imageReviewCollectionFactory;
        $this->configHelper = $configHelper;
        $this->imageHelper = $imageHelper;
        $this->_ratingCollectionF = $ratingCollectionF;
        $this->votesFactory = $votesFactory;
        parent::__construct($context, $productRepository, $reviewFactory, $voteFactory, $ratingFactory, $currentCustomer, $data);
    }

    public function getImageReviewByReviewId() {
        $imageReviewCollection = $this->imageReviewCollectionFactory->create();
        $imageReviewCollection->addFieldToFilter("review_id", $this->getReviewId());
        $imageReviewCollection->load();
        return $imageReviewCollection;
    }

    /**
     * @param $item
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getFullImagePath($item)
    {
        return $this->imageHelper->getFullPath($item->getPath());
    }

    /**
     * @param $item
     * @return string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getResizedImagePath($item)
    {
        return $this->imageHelper->resize($item->getPath(), $this->configHelper->getReviewImageWidth() * 2);
    }

    /**
     * @return string
     */
    public function getMaxHeight()
    {
        return $this->configHelper->getReviewImageWidth();
    }

    /**
     * @return int
     */
    public function getReviewId()
    {
        return $this->reviewId;
    }

    /**
     * @param $reviewId
     *
     * @return $this
     */
    public function setReviewId($reviewId)
    {
        $this->reviewId = $reviewId;
        return $this;
    }

    public function getAction()
    {
        return $this->getUrl(
            'accounttab/review/save'
        );
    }

    public function getRating()
    {
        if (!$this->getRatingCollection()) {
            $ratingCollection = $this->_voteFactory->create()->getResourceCollection()->setReviewFilter(
                $this->getReviewId()
            )->addRatingInfo(
                $this->_storeManager->getStore()->getId()
            )->setStoreFilter(
                $this->_storeManager->getStore()->getId()
            )->load();

            $this->setRatingCollection($ratingCollection->getSize() ? $ratingCollection : false);
        }
        return $this->getRatingCollection();
    }

    public function getOptions()
    {
        $ratingData = $this->getRating()->getData();
        $optionsId = $ratingData[0]['rating_id'];
        $this->_voteCollection = $this->votesFactory->create()->setReviewFilter(
            $this->getReviewId()
        )->addOptionInfo()->load()->addRatingOptions();
       if ($optionsId) {
            return $this->_ratingCollectionF->create()->addRatingFilter(
                $optionsId
            )->setPositionOrder()->load()->getItems();
        }
        return [];
    }

    public function isSelected($option, $rating)
    {
        if ($this->getIsIndependentMode()) {
            $ratings = $this->getRequest()->getParam('ratings');

            if (isset($ratings[$option->getRatingId()])) {
                return $option->getId() == $ratings[$option->getRatingId()];
            } elseif (!$this->_voteCollection) {
                return false;
            }
        }

        if ($this->_voteCollection) {
            foreach ($this->_voteCollection as $vote) {
                if ($option->getId() == $vote->getOptionId()) {
                    return true;
                }
            }
        }
        return false;
    }
    public function getNewRatings()
    {
        return $this->_ratingFactory->create()->getResourceCollection()->addEntityFilter(
            'product'
        )->setPositionOrder()->addRatingPerStoreName(
            $this->_storeManager->getStore()->getId()
        )->setStoreFilter(
            $this->_storeManager->getStore()->getId()
        )->setActiveFilter(
            true
        )->load()->addOptionToItems();
    }
}



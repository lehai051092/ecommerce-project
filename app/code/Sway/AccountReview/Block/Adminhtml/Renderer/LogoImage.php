<?php

namespace Sway\AccountReview\Block\Adminhtml\Renderer;

use Magento\Framework\Data\Form\Element\CollectionFactory;
use Magento\Framework\Data\Form\Element\Factory;
use Magento\Framework\Escaper;
use Magento\Framework\Math\Random;
use Magento\Framework\Registry;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Helper\SecureHtmlRenderer;
use Sway\AdvancedReview\Helper\Config;
use Sway\AdvancedReview\Helper\ImageHelper;
use Sway\AdvancedReview\Model\ResourceModel\Images\Collection;
use Sway\AdvancedReview\Model\ResourceModel\Images\CollectionFactory as ReviewImageCollectionFactory;


class LogoImage extends \Magento\Framework\Data\Form\Element\Image
{
    protected $collectionFactory;
    protected $configHelper;
    protected $imageHelper;
    protected $registry;
    public function __construct(
        Factory                      $factoryElement,
        CollectionFactory            $factoryCollection,
        Escaper                      $escaper,
        UrlInterface                 $urlBuilder,
        ReviewImageCollectionFactory $collectionFactory,
        Config                       $configHelper,
        ImageHelper                  $imageHelper,
        Registry $registry,
                                     $data = [],
        ?SecureHtmlRenderer          $secureRenderer = null,
        ?Random                      $random = null)
    {
        parent::__construct(
            $factoryElement,
            $factoryCollection,
            $escaper,
            $urlBuilder,
            $data,
            $secureRenderer,
            $random
        );
        $this->collectionFactory = $collectionFactory;
        $this->configHelper = $configHelper;
        $this->imageHelper = $imageHelper;
        $this->_coreRegistry = $registry;
    }

    /**
     * @return string
     */
    public function getElementHtml()
    {
        $imageCollections  = $this->getCollection()->getData();
        $html = '';
        if (count($imageCollections)) {
            $imageCollection = array_chunk($imageCollections,3);
            foreach ($imageCollection as $imageReviews) {
                $html .= '<div style="display: inline-flex;margin-bottom: 50px">';
                foreach ($imageReviews as $imageReview) {
                    $html.= '<img style="padding-right:50px" src="' . $this->getFullImagePath($imageReview) . '" width="300"/>';
                }
                $html .= '</div>';
            }
        }
        return $html;
    }

    public function getCollection()
    {

        $review = $this->_coreRegistry->registry('review_data');
        $reviewId = $review->getId();
        /** @var Collection $collection */
        $collection = $this->collectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('review_id', $reviewId);

        return $collection;
    }

    public function getFullImagePath($item)
    {
        return $this->imageHelper->getFullPath($item['path']);
    }
}


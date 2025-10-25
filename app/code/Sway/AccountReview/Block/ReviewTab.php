<?php
declare(strict_types=1);

namespace Sway\AccountReview\Block;

use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Block\Product\ListProduct;
use Magento\Catalog\Helper\Output as OutputHelper;
use Magento\Catalog\Model\Layer\Resolver;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\Data\Helper\PostHelper;
use Magento\Framework\Url\Helper\Data;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Sales\Model\ResourceModel\Order\Item\CollectionFactory as ItemCollectionFactory;
use Magento\Review\Model\ResourceModel\Review\CollectionFactory as ReviewCollectionFactory;

class ReviewTab extends ListProduct
{
    const ORDER_COMPLETE_STATE = ['complete',"closed"];
    /**
     * @var ProductCollectionFactory
     */
    public $productCollectionFactory;
    /**
     * @var ItemCollectionFactory
     */
    public $itemCollectionFactory;
    public $reviewCollectionFactory;
    /**
     * @var SessionFactory
     */
    public $customerSession;

    public function __construct(
        Context                     $context,
        PostHelper                  $postDataHelper,
        Resolver                    $layerResolver,
        CategoryRepositoryInterface $categoryRepository,
        Data                        $urlHelper,
        ItemCollectionFactory       $itemCollectionFactory,
        SessionFactory              $customerSession,
        ProductCollectionFactory    $productCollectionFactory,
        ReviewCollectionFactory     $reviewCollectionFactory,
        array                       $data = [],
        ?OutputHelper               $outputHelper = null
    ) {
        parent::__construct(
            $context,
            $postDataHelper,
            $layerResolver,
            $categoryRepository,
            $urlHelper,
            $data,
            $outputHelper
        );
        $this->productCollectionFactory = $productCollectionFactory;
        $this->itemCollectionFactory = $itemCollectionFactory;
        $this->reviewCollectionFactory = $reviewCollectionFactory;
        $this->customerSession = $customerSession;
    }

    /**
     * @return mixed
     */
    public function getItemProductCollection()
    {
        $customerId = $this->getCustomer()->getId();
        $orderCollection = $this->itemCollectionFactory->create();
        $orderCollection->getSelect()->joinLeft(
            'sales_order',
            'sales_order.entity_id=main_table.order_id',
            ['increment_id']
        )->where('sales_order.customer_id=?', $customerId
        )->where("sales_order.state in (?)", self::ORDER_COMPLETE_STATE
        )->where("sales_order.is_customer_received = 1 ");
        $products = [];
        if ($orderCollection->count()) {
            foreach ($orderCollection as $item) {
                $products[$item->getProductId()] = $item->getProductId();
            }
        }
        $rating = $this->reviewCollectionFactory->create();
        $collectionReview = $rating->addFieldToSelect('entity_pk_value')
            ->addFieldToFilter('entity_pk_value',['in'=>array_keys($products)])
            ->addFieldToFilter('customer_id',$customerId);
        if ($collectionReview->count()) {
            foreach ($collectionReview as $review) {
                if (array_key_exists($review->getEntityPkValue(),$products))
                    unset($products[$review->getEntityPkValue()]);
            }
        }
        $productCollection = $this->productCollectionFactory->create();
        $productCollection->addAttributeToSelect('*');
        $productCollection->addAttributeToFilter('entity_id',['in'=> array_keys($products)]);
        return $productCollection;
    }

    public function getCacheLifetime()
    {
        return false;
    }

    /**
     * @return mixed
     */
    public function getProductCollection()
    {
        $page = ($this->getRequest()->getParam('p')) ? $this->getRequest()->getParam('p') : 1;
        $pageSize = ($this->getRequest()->getParam('limit')) ? $this->getRequest()->getParam('limit') : 3;
        $newsCollection = $this->getItemProductCollection();
        $newsCollection->setPageSize($pageSize);
        $newsCollection->setCurPage($page);
        return $newsCollection;
    }

    /**
     * @return string
     */
    public function getPagerHtml()
    {
        return $this->getChildHtml('pager');
    }

    /**
     * @return void
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    protected function _prepareLayout()
    {
        parent::_prepareLayout();
        if ($this->getProductCollection()) {
            $pager = $this->getLayout()->createBlock(
                'Magento\Theme\Block\Html\Pager',
                'news.pager'
            )->setAvailableLimit(array(3 => 3, 6 => 6, 9 => 9))->setShowPerPage(true)->setCollection(
                $this->getProductCollection()
            );
            $this->setChild('pager', $pager);
            $this->getProductCollection()->load();
        }
    }
    /**
     * @return mixed
     */
    public function getCustomer()
    {
        return $this->customerSession->create()->getCustomer();
    }
}

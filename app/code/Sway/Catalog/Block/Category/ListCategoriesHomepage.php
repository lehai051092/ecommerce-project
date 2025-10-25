<?php

namespace Sway\Catalog\Block\Category;

use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;

class ListCategoriesHomepage extends \Magento\Framework\View\Element\Template
{
    protected $_template = 'Sway_Catalog::category/list_categories_homepage.phtml';

    protected $categoryCollectionFactory;

    public function __construct(
        CategoryCollectionFactory $categoryCollectionFactory,
        \Magento\Framework\View\Element\Template\Context $context
    ) {
        $this->categoryCollectionFactory = $categoryCollectionFactory;
        parent::__construct($context);
    }

    public function getCategories()
    {
        $categories = $this->categoryCollectionFactory->create();
        $categories->addFieldToFilter('parent_id', ['gt' => 1])
            ->addAttributeToSelect('*');

        return $categories;
    }
}

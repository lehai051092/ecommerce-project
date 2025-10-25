<?php

namespace Sway\Api\Model\Api;

use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Sway\Api\Category\CategoryInterface;

class Category implements CategoryInterface
{
    protected $categoryCollectionFactory;

    public function __construct(CategoryCollectionFactory $categoryCollectionFactory)
    {
        $this->categoryCollectionFactory = $categoryCollectionFactory;
    }

    public function listAll()
    {
        // Get 10 category for homepage app
        $categories = $this->categoryCollectionFactory->create();
        $categories->addFieldToFilter('parent_id', ['gt' => 1])
            ->addAttributeToSelect('*');

        return $categories
            ->setPageSize(10)
            ->setCurPage(1)
            ->load()
            ->toArray();
    }
}

<?php
declare(strict_types=1);

namespace Sway\AdvancedReview\Model\Repository;

use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Sway\AdvancedReview\Api\Data\RatingSearchResultInterface;
use Magento\Review\Model\ResourceModel\Rating\CollectionFactory;
use Sway\AdvancedReview\Api\Data\RatingSearchResultInterfaceFactory;

/**
 * Class Sway\AdvancedReview\Model\Repository\RatingRepository
 */
class RatingRepository implements \Sway\AdvancedReview\Api\RatingRepositoryInterface
{
    /**
     * @var CollectionProcessorInterface
     */
    private $collectionProcessor;

    /**
     * @var RatingSearchResultInterfaceFactory
     */
    private $searchResultInterfaceFactory;

    /**
     * @var CollectionFactory
     */
    private $collectionFactory;

    /**
     * @param CollectionFactory $collectionFactory
     * @param CollectionProcessorInterface $collectionProcessor
     * @param RatingSearchResultInterfaceFactory $searchResultInterfaceFactory
     */
    public function __construct(
        CollectionFactory $collectionFactory,
        CollectionProcessorInterface $collectionProcessor,
        RatingSearchResultInterfaceFactory $searchResultInterfaceFactory
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->collectionProcessor = $collectionProcessor;
        $this->searchResultInterfaceFactory = $searchResultInterfaceFactory;
    }

    /**
     * @param  SearchCriteriaInterface $searchCriteria
     * @return RatingSearchResultInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria)
    {
        $collection = $this->collectionFactory->create()
            ->addEntityFilter('product')
            ->addFieldToFilter('is_active', true)
            ->addOptionToItems();
        $this->collectionProcessor->process($searchCriteria, $collection);
        $searchResults = $this->searchResultInterfaceFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $items = [];

        foreach ($collection as $model) {
            $items[] = $model;
        }

        $searchResults->setItems($items);
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }
}

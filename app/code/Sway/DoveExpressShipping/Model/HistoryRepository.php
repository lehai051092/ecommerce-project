<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model;

use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Sway\DoveExpressShipping\Api\Data\HistoryInterface;
use Sway\DoveExpressShipping\Api\Data\HistoryInterfaceFactory;
use Sway\DoveExpressShipping\Api\Data\HistorySearchResultsInterfaceFactory;
use Sway\DoveExpressShipping\Api\HistoryRepositoryInterface;
use Sway\DoveExpressShipping\Model\ResourceModel\History as ResourceHistory;
use Sway\DoveExpressShipping\Model\ResourceModel\History\CollectionFactory as HistoryCollectionFactory;

class HistoryRepository implements HistoryRepositoryInterface
{

    /**
     * @var HistoryInterfaceFactory
     */
    protected $historyFactory;

    /**
     * @var CollectionProcessorInterface
     */
    protected $collectionProcessor;

    /**
     * @var ResourceHistory
     */
    protected $resource;

    /**
     * @var HistoryCollectionFactory
     */
    protected $historyCollectionFactory;

    /**
     * @var History
     */
    protected $searchResultsFactory;


    /**
     * @param ResourceHistory $resource
     * @param HistoryInterfaceFactory $historyFactory
     * @param HistoryCollectionFactory $historyCollectionFactory
     * @param HistorySearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ResourceHistory $resource,
        HistoryInterfaceFactory $historyFactory,
        HistoryCollectionFactory $historyCollectionFactory,
        HistorySearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource = $resource;
        $this->historyFactory = $historyFactory;
        $this->historyCollectionFactory = $historyCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function save(HistoryInterface $history)
    {
        try {
            $this->resource->save($history);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the history: %1',
                $exception->getMessage()
            ));
        }
        return $history;
    }

    /**
     * @inheritDoc
     */
    public function get($historyId)
    {
        $history = $this->historyFactory->create();
        $this->resource->load($history, $historyId);
        if (!$history->getId()) {
            throw new NoSuchEntityException(__('History with id "%1" does not exist.', $historyId));
        }
        return $history;
    }

    /**
     * @inheritDoc
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $criteria
    ) {
        $collection = $this->historyCollectionFactory->create();

        $this->collectionProcessor->process($criteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($criteria);

        $items = [];
        foreach ($collection as $model) {
            $items[] = $model;
        }

        $searchResults->setItems($items);
        $searchResults->setTotalCount($collection->getSize());
        return $searchResults;
    }

    /**
     * @inheritDoc
     */
    public function delete(HistoryInterface $history)
    {
        try {
            $historyModel = $this->historyFactory->create();
            $this->resource->load($historyModel, $history->getHistoryId());
            $this->resource->delete($historyModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the History: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($historyId)
    {
        return $this->delete($this->get($historyId));
    }
}

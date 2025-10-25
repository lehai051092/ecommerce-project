<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\VietnamLocation\Model;

use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Sway\VietnamLocation\Api\Data\VietnamLocationInterface;
use Sway\VietnamLocation\Api\Data\VietnamLocationInterfaceFactory;
use Sway\VietnamLocation\Api\Data\VietnamLocationSearchResultsInterfaceFactory;
use Sway\VietnamLocation\Api\VietnamLocationRepositoryInterface;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation as ResourceVietnamLocation;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as VietnamLocationCollectionFactory;

class VietnamLocationRepository implements VietnamLocationRepositoryInterface
{

    /**
     * @var VietnamLocationInterfaceFactory
     */
    protected $vietnamLocationFactory;

    /**
     * @var VietnamLocation
     */
    protected $searchResultsFactory;

    /**
     * @var CollectionProcessorInterface
     */
    protected $collectionProcessor;

    /**
     * @var ResourceVietnamLocation
     */
    protected $resource;

    /**
     * @var VietnamLocationCollectionFactory
     */
    protected $vietnamLocationCollectionFactory;


    /**
     * @param ResourceVietnamLocation $resource
     * @param VietnamLocationInterfaceFactory $vietnamLocationFactory
     * @param VietnamLocationCollectionFactory $vietnamLocationCollectionFactory
     * @param VietnamLocationSearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ResourceVietnamLocation $resource,
        VietnamLocationInterfaceFactory $vietnamLocationFactory,
        VietnamLocationCollectionFactory $vietnamLocationCollectionFactory,
        VietnamLocationSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource = $resource;
        $this->vietnamLocationFactory = $vietnamLocationFactory;
        $this->vietnamLocationCollectionFactory = $vietnamLocationCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function save(
        VietnamLocationInterface $vietnamLocation
    ) {
        try {
            $this->resource->save($vietnamLocation);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the vietnamLocation: %1',
                $exception->getMessage()
            ));
        }
        return $vietnamLocation;
    }

    /**
     * @inheritDoc
     */
    public function get($vietnamLocationId)
    {
        $vietnamLocation = $this->vietnamLocationFactory->create();
        $this->resource->load($vietnamLocation, $vietnamLocationId);
        if (!$vietnamLocation->getId()) {
            throw new NoSuchEntityException(__('VietnamLocation with id "%1" does not exist.', $vietnamLocationId));
        }
        return $vietnamLocation;
    }

    /**
     * @inheritDoc
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $criteria
    ) {
        $collection = $this->vietnamLocationCollectionFactory->create();
        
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
    public function delete(
        VietnamLocationInterface $vietnamLocation
    ) {
        try {
            $vietnamLocationModel = $this->vietnamLocationFactory->create();
            $this->resource->load($vietnamLocationModel, $vietnamLocation->getVietnamlocationId());
            $this->resource->delete($vietnamLocationModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the VietnamLocation: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($vietnamLocationId)
    {
        return $this->delete($this->get($vietnamLocationId));
    }
}


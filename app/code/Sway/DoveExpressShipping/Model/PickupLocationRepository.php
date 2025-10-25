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
use Sway\DoveExpressShipping\Api\Data\PickupLocationInterface;
use Sway\DoveExpressShipping\Api\Data\PickupLocationInterfaceFactory;
use Sway\DoveExpressShipping\Api\Data\PickupLocationSearchResultsInterfaceFactory;
use Sway\DoveExpressShipping\Api\PickupLocationRepositoryInterface;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation as ResourcePickupLocation;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory as PickupLocationCollectionFactory;

class PickupLocationRepository implements PickupLocationRepositoryInterface
{

    /**
     * @var PickupLocation
     */
    protected $searchResultsFactory;

    /**
     * @var CollectionProcessorInterface
     */
    protected $collectionProcessor;

    /**
     * @var ResourcePickupLocation
     */
    protected $resource;

    /**
     * @var PickupLocationCollectionFactory
     */
    protected $pickupLocationCollectionFactory;

    /**
     * @var PickupLocationInterfaceFactory
     */
    protected $pickupLocationFactory;


    /**
     * @param ResourcePickupLocation $resource
     * @param PickupLocationInterfaceFactory $pickupLocationFactory
     * @param PickupLocationCollectionFactory $pickupLocationCollectionFactory
     * @param PickupLocationSearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ResourcePickupLocation $resource,
        PickupLocationInterfaceFactory $pickupLocationFactory,
        PickupLocationCollectionFactory $pickupLocationCollectionFactory,
        PickupLocationSearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource = $resource;
        $this->pickupLocationFactory = $pickupLocationFactory;
        $this->pickupLocationCollectionFactory = $pickupLocationCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function save(PickupLocationInterface $pickupLocation)
    {
        try {
            $this->resource->save($pickupLocation);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the pickupLocation: %1',
                $exception->getMessage()
            ));
        }
        return $pickupLocation;
    }

    /**
     * @inheritDoc
     */
    public function get($pickupLocationId)
    {
        $pickupLocation = $this->pickupLocationFactory->create();
        $this->resource->load($pickupLocation, $pickupLocationId);
        if (!$pickupLocation->getId()) {
            throw new NoSuchEntityException(__('PickupLocation with id "%1" does not exist.', $pickupLocationId));
        }
        return $pickupLocation;
    }

    /**
     * @inheritDoc
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $criteria
    ) {
        $collection = $this->pickupLocationCollectionFactory->create();
        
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
    public function delete(PickupLocationInterface $pickupLocation)
    {
        try {
            $pickupLocationModel = $this->pickupLocationFactory->create();
            $this->resource->load($pickupLocationModel, $pickupLocation->getPickuplocationId());
            $this->resource->delete($pickupLocationModel);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the PickupLocation: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($pickupLocationId)
    {
        return $this->delete($this->get($pickupLocationId));
    }
}


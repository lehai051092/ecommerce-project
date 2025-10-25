<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\PageBuilder\Model;

use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Sway\PageBuilder\Api\Data\IPV4Interface;
use Sway\PageBuilder\Api\Data\IPV4InterfaceFactory;
use Sway\PageBuilder\Api\Data\IPV4SearchResultsInterfaceFactory;
use Sway\PageBuilder\Api\IPV4RepositoryInterface;
use Sway\PageBuilder\Model\ResourceModel\IPV4 as ResourceIPV4;
use Sway\PageBuilder\Model\ResourceModel\IPV4\CollectionFactory as IPV4CollectionFactory;

class IPV4Repository implements IPV4RepositoryInterface
{

    /**
     * @var CollectionProcessorInterface
     */
    protected $collectionProcessor;

    /**
     * @var IPV4
     */
    protected $searchResultsFactory;

    /**
     * @var IPV4InterfaceFactory
     */
    protected $iPV4Factory;

    /**
     * @var IPV4CollectionFactory
     */
    protected $iPV4CollectionFactory;

    /**
     * @var ResourceIPV4
     */
    protected $resource;


    /**
     * @param ResourceIPV4 $resource
     * @param IPV4InterfaceFactory $iPV4Factory
     * @param IPV4CollectionFactory $iPV4CollectionFactory
     * @param IPV4SearchResultsInterfaceFactory $searchResultsFactory
     * @param CollectionProcessorInterface $collectionProcessor
     */
    public function __construct(
        ResourceIPV4 $resource,
        IPV4InterfaceFactory $iPV4Factory,
        IPV4CollectionFactory $iPV4CollectionFactory,
        IPV4SearchResultsInterfaceFactory $searchResultsFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource = $resource;
        $this->iPV4Factory = $iPV4Factory;
        $this->iPV4CollectionFactory = $iPV4CollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @inheritDoc
     */
    public function save(IPV4Interface $iPV4)
    {
        try {
            $this->resource->save($iPV4);
        } catch (\Exception $exception) {
            throw new CouldNotSaveException(__(
                'Could not save the iPV4: %1',
                $exception->getMessage()
            ));
        }
        return $iPV4;
    }

    /**
     * @inheritDoc
     */
    public function get($iPV4Id)
    {
        $iPV4 = $this->iPV4Factory->create();
        $this->resource->load($iPV4, $iPV4Id);
        if (!$iPV4->getId()) {
            throw new NoSuchEntityException(__('IPV4 with id "%1" does not exist.', $iPV4Id));
        }
        return $iPV4;
    }

    /**
     * @inheritDoc
     */
    public function getList(
        \Magento\Framework\Api\SearchCriteriaInterface $criteria
    ) {
        $collection = $this->iPV4CollectionFactory->create();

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
    public function delete(IPV4Interface $iPV4)
    {
        try {
            $iPV4Model = $this->iPV4Factory->create();
            $this->resource->load($iPV4Model, $iPV4->getIpv4Id());
            $this->resource->delete($iPV4Model);
        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(__(
                'Could not delete the IPV4: %1',
                $exception->getMessage()
            ));
        }
        return true;
    }

    /**
     * @inheritDoc
     */
    public function deleteById($iPV4Id)
    {
        return $this->delete($this->get($iPV4Id));
    }
}

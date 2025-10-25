<?php
declare(strict_types=1);

namespace Sway\Sales\Model;

use Magento\CatalogRule\Model\ResourceModel\Rule\CollectionFactory;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\App\ResourceConnection;
use Sway\Sales\Api\Data\CatalogPromotionSearchResultInterface;
use Sway\Sales\Api\Data\CatalogPromotionSearchResultInterfaceFactory;

/**
 * Class Sway\Sales\Model\CatalogPromotionRepository
 */
class CatalogPromotionRepository implements \Sway\Sales\Api\CatalogPromotionRepositoryInterface
{
    /**
     * @var CollectionFactory
     */
    private $collectionFactory;

    /**
     * @var CollectionProcessorInterface
     */
    private $collectionProcessor;

    /**
     * @var CatalogPromotionSearchResultInterfaceFactory
     */
    private $catalogPromotionSearchResultFactory;

    /**
     * @var ResourceConnection
     */
    private $resourceConnection;

    /**
     * @param ResourceConnection $resourceConnection
     * @param CollectionFactory $collectionFactory
     * @param CollectionProcessorInterface $collectionProcessor
     * @param CatalogPromotionSearchResultInterfaceFactory $catalogPromotionSearchResultFactory
     */
    public function __construct(
        ResourceConnection $resourceConnection,
        CollectionFactory $collectionFactory,
        CollectionProcessorInterface $collectionProcessor,
        CatalogPromotionSearchResultInterfaceFactory $catalogPromotionSearchResultFactory
    ) {
        $this->resourceConnection = $resourceConnection;
        $this->collectionFactory = $collectionFactory;
        $this->collectionProcessor = $collectionProcessor;
        $this->catalogPromotionSearchResultFactory = $catalogPromotionSearchResultFactory;
    }

    /**
     * Retrieve catalog rules that match te specified criteria.
     *
     * @param  SearchCriteriaInterface $searchCriteria
     * @param  string|int $customerId
     * @param  string|int $customerGroupId
     * @return CatalogPromotionSearchResultInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria, $customerId, $customerGroupId)
    {
        $connection = $this->resourceConnection->getConnection();
        $query = $connection->select()->from(
            $connection->getTableName('salesrule_customer_group')
        )->where(
            'customer_group_id = ?',
            $customerGroupId
        );
        $data = $connection->fetchAll($query);
        $ruleIds = [];
        foreach ($data as $datum) {
            $ruleIds[] = $datum['rule_id'];
        }

        $collection = $this->collectionFactory->create()
            ->addFieldToFilter('is_active', 1)
            ->addFieldToFilter('from_date', ['lteq' => date('Y-m-d')])
            ->addFieldToFilter('rule_id', ['in' => $ruleIds]);
        $collection->getSelect()->where('to_date IS NULL OR to_date >= ?', date('Y-m-d'));
        $this->collectionProcessor->process($searchCriteria, $collection);
        $searchResults = $this->catalogPromotionSearchResultFactory->create();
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

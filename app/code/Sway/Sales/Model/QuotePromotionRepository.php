<?php
declare(strict_types=1);

namespace Sway\Sales\Model;

use Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\SalesRule\Api\Data\RuleSearchResultInterface;
use Magento\SalesRule\Api\Data\RuleSearchResultInterfaceFactory;
use Magento\SalesRule\Model\Converter\ToDataModel;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory;

/**
 * Class Sway\Sales\Model\RuleRepository
 */
class QuotePromotionRepository implements \Sway\Sales\Api\QuotePromotionRepositoryInterface
{

    /**
     * @var \Magento\SalesRule\Model\Converter\ToDataModel
     */
    protected $toDataModelConverter;

    /**
     * @var \Magento\Framework\Reflection\DataObjectProcessor
     */
    protected $dataObjectProcessor;

    /**
     * @var \Magento\SalesRule\Api\Data\RuleSearchResultInterfaceFactory
     */
    protected $searchResultFactory;

    /**
     * @var \Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface
     */
    protected $extensionAttributesJoinProcessor;

    /**
     * @var \Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory
     */
    protected $ruleCollectionFactory;

    /**
     * @var \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface
     */
    private $collectionProcessor;

    /**
     * @var ResourceConnection
     */
    private $resourceConnection;

    /**
     * RuleRepository constructor.
     * @param ResourceConnection $resourceConnection
     * @param ToDataModel $toDataModelConverter
     * @param RuleSearchResultInterfaceFactory $searchResultFactory
     * @param JoinProcessorInterface $extensionAttributesJoinProcessor
     * @param CollectionFactory $ruleCollectionFactory
     * @param CollectionProcessorInterface|null $collectionProcessor
     * @SuppressWarnings(PHPMD.ExcessiveParameterList)
     */
    public function __construct(
        ResourceConnection $resourceConnection,
        \Magento\SalesRule\Model\Converter\ToDataModel $toDataModelConverter,
        \Magento\SalesRule\Api\Data\RuleSearchResultInterfaceFactory $searchResultFactory,
        \Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface $extensionAttributesJoinProcessor,
        \Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory $ruleCollectionFactory,
        CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resourceConnection = $resourceConnection;
        $this->toDataModelConverter = $toDataModelConverter;
        $this->searchResultFactory = $searchResultFactory;
        $this->extensionAttributesJoinProcessor = $extensionAttributesJoinProcessor;
        $this->ruleCollectionFactory = $ruleCollectionFactory;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * Retrieve sales rules that match te specified criteria.
     *
     * @param  SearchCriteriaInterface $searchCriteria
     * @param  string|int $customerId
     * @param  string|int $customerGroupId
     * @return RuleSearchResultInterface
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

        /** @var \Magento\SalesRule\Model\ResourceModel\Rule\Collection $collection */
        $collection = $this->ruleCollectionFactory->create()
            ->addFieldToFilter('coupon_type', 1)
            ->addFieldToFilter('is_active', 1)
            ->addFieldToFilter('from_date', ['lteq' => date('Y-m-d')])
            ->addFieldToFilter('rule_id', ['in' => $ruleIds]);
        $collection->getSelect()->where('to_date IS NULL OR to_date >= ?', date('Y-m-d'));
        $ruleInterfaceName = \Magento\SalesRule\Api\Data\RuleInterface::class;
        $this->extensionAttributesJoinProcessor->process($collection, $ruleInterfaceName);
        $this->collectionProcessor->process($searchCriteria, $collection);
        $rules = [];
        /** @var \Magento\SalesRule\Model\Rule $ruleModel */
        foreach ($collection->getItems() as $ruleModel) {
            $ruleModel->load($ruleModel->getId());
            $ruleModel->getStoreLabels();
            $rules[] = $this->toDataModelConverter->toDataModel($ruleModel);
        }

        $searchResults = $this->searchResultFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($rules);
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }
}

<?php
declare(strict_types=1);

namespace Sway\Sales\Model;

use Magento\Framework\Api\ExtensionAttribute\JoinProcessorInterface;
use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\SalesRule\Model\Coupon;
use Magento\SalesRule\Model\Data\Rule;
use Magento\SalesRule\Model\ResourceModel\Coupon\CollectionFactory;
use Magento\SalesRule\Model\Spi\CouponResourceInterface;
use Sway\Sales\Api\Data\VoucherSearchResultInterface;
use Magento\SalesRule\Model\CouponFactory;
use Sway\Sales\Api\Data\VoucherSearchResultInterfaceFactory;

/**
 * Class Sway\Sales\Model\VoucherRepository
 */
class VoucherRepository implements \Sway\Sales\Api\VoucherRepositoryInterface
{
    /**
     * @var CouponFactory
     */
    protected $couponFactory;

    /**
     * @var VoucherSearchResultInterfaceFactory
     */
    protected $searchResultFactory;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @var CouponResourceInterface
     */
    protected $resourceModel;

    /**
     * @var JoinProcessorInterface
     */
    protected $extensionAttributesJoinProcessor;

    /**
     * @var CollectionProcessorInterface
     */
    private $collectionProcessor;

    /**
     * @var ResourceConnection
     */
    private $resourceConnection;

    /**
     * @param ResourceConnection $resourceConnection
     * @param CouponFactory $couponFactory
     * @param VoucherSearchResultInterfaceFactory $searchResultFactory
     * @param CollectionFactory $collectionFactory
     * @param CouponResourceInterface $resourceModel
     * @param JoinProcessorInterface $extensionAttributesJoinProcessor
     * @param CollectionProcessorInterface|null $collectionProcessor
     */
    public function __construct(
        ResourceConnection $resourceConnection,
        CouponFactory                       $couponFactory,
        VoucherSearchResultInterfaceFactory $searchResultFactory,
        CollectionFactory                   $collectionFactory,
        CouponResourceInterface             $resourceModel,
        JoinProcessorInterface              $extensionAttributesJoinProcessor,
        CollectionProcessorInterface        $collectionProcessor
    ) {
        $this->resourceConnection = $resourceConnection;
        $this->couponFactory = $couponFactory;
        $this->searchResultFactory = $searchResultFactory;
        $this->collectionFactory = $collectionFactory;
        $this->resourceModel = $resourceModel;
        $this->extensionAttributesJoinProcessor = $extensionAttributesJoinProcessor;
        $this->collectionProcessor = $collectionProcessor;
    }

    /**
     * @param string $voucherCode
     * @return \Sway\Sales\Api\Data\VoucherInterface|\Magento\Framework\DataObject
     * @throws NoSuchEntityException
     */
    public function get($voucherCode)
    {
        /** @var \Magento\SalesRule\Model\ResourceModel\Coupon\Collection $collection */
        $collection = $this->collectionFactory->create();
        $this->_joinSalesRuleTable($collection);
        $coupon = $collection->addFieldToFilter(Coupon::KEY_CODE, $voucherCode)->getFirstItem();
        if (!$coupon->getCouponId()) {
            throw new \Magento\Framework\Exception\NoSuchEntityException();
        }

        return $coupon;
    }

    /**
     * Retrieve a voucher using the specified search criteria.
     *
     * @param  SearchCriteriaInterface $searchCriteria
     * @param  string|int $customerId
     * @param  string|int $customerGroupId
     * @return VoucherSearchResultInterface
     */
    public function getList($searchCriteria, $customerId, $customerGroupId)
    {
        $connection = $this->resourceConnection->getConnection();
        $query = $connection->select()->from(
            $connection->getTableName('salesrule_customer_group')
        )->where('customer_group_id = ?', $customerGroupId);
        $data = $connection->fetchAll($query);
        $ruleIds = [];
        foreach ($data as $datum) {
            $ruleIds[] = $datum['rule_id'];
        }
        /** @var \Magento\SalesRule\Model\ResourceModel\Coupon\Collection $collection */
        $collection = $this->collectionFactory->create();
        $this->_joinSalesRuleTable($collection);
        $collection->addFieldToFilter(Rule::KEY_RULE_ID, ['in' => $ruleIds])
            ->addFieldToFilter(Rule::KEY_IS_ACTIVE, true)
            ->addFieldToFilter(Rule::KEY_FROM_DATE, ['lteq' => date('Y-m-d')]);
        $collection->getSelect()->where('to_date IS NULL OR to_date >= ?', date('Y-m-d'));
        $couponInterfaceName = \Sway\Sales\Api\Data\VoucherInterface::class;
        $this->extensionAttributesJoinProcessor->process($collection, $couponInterfaceName);
        $this->collectionProcessor->process($searchCriteria, $collection);
        $searchResults = $this->searchResultFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }

    /**
     * @param  \Magento\SalesRule\Model\ResourceModel\Coupon\Collection $collection
     * @return \Magento\SalesRule\Model\ResourceModel\Coupon\Collection
     */
    protected function _joinSalesRuleTable($collection)
    {
        $collection->getSelect()
            ->joinLeft(
                ['salesrule' => $collection->getTable('salesrule')],
                'salesrule.rule_id = main_table.rule_id',
                [
                    Rule::KEY_NAME => 'salesrule.' . Rule::KEY_NAME,
                    Rule::KEY_DESCRIPTION => 'salesrule.' . Rule::KEY_DESCRIPTION,
                    Rule::KEY_FROM_DATE => 'salesrule.' . Rule::KEY_FROM_DATE,
                    Rule::KEY_TO_DATE => 'salesrule.' . Rule::KEY_TO_DATE,
                    Rule::KEY_IS_ACTIVE => 'salesrule.' . Rule::KEY_IS_ACTIVE,
                    Rule::KEY_DISCOUNT_AMOUNT => 'salesrule.' . Rule::KEY_DISCOUNT_AMOUNT,
                    Rule::KEY_SIMPLE_ACTION => 'salesrule.' . Rule::KEY_SIMPLE_ACTION,
                    Rule::KEY_RULE_ID => 'main_table.' . Rule::KEY_RULE_ID
                ]
            );
        $collection->addFilterToMap(Rule::KEY_RULE_ID, 'main_table.' . Rule::KEY_RULE_ID);

        return $collection;
    }
}

<?php

namespace Sway\AdvancedPermissions\Model\ResourceModel\CustomerGrid;

use Magento\Backend\Model\Auth\Session;
use Magento\Customer\Model\ResourceModel\Customer;
use Magento\Framework\Data\Collection\Db\FetchStrategyInterface as FetchStrategy;
use Magento\Framework\Data\Collection\EntityFactoryInterface as EntityFactory;
use Magento\Framework\Event\ManagerInterface as EventManager;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Psr\Log\LoggerInterface as Logger;

/**
 * Customer Grid Collection Class
 */
class Collection extends \Magento\Customer\Model\ResourceModel\Grid\Collection
{
    public Session $adminSession;

    /**
     * @param EntityFactory $entityFactory
     * @param Logger $logger
     * @param FetchStrategy $fetchStrategy
     * @param EventManager $eventManager
     * @param ResolverInterface $localeResolver
     * @param Session $adminSession
     * @param string $mainTable
     * @param string $resourceModel
     * @param TimezoneInterface|null $timeZone
     */
    public function __construct(
        EntityFactory                       $entityFactory,
        Logger                              $logger,
        FetchStrategy                       $fetchStrategy,
        EventManager                        $eventManager,
        ResolverInterface                   $localeResolver,
        Session $adminSession,
                                            $mainTable = 'customer_grid_flat',
                                            $resourceModel = Customer::class,
        TimezoneInterface                   $timeZone = null
    ) {
        $this->adminSession = $adminSession;
        parent::__construct(
            $entityFactory,
            $logger,
            $fetchStrategy,
            $eventManager,
            $localeResolver,
            $mainTable,
            $resourceModel,
            $timeZone
        );
    }

    /**
     * @return $this|\Magento\Customer\Model\ResourceModel\Grid\Collection|Collection|void
     */
    protected function _initSelect()
    {
        parent::_initSelect();

        if (!is_null($this->adminSession->getUser())) {
            $this->getSelect()->joinInner(
                ['ce_gird' => $this->getTable('customer_entity')],
                'main_table.entity_id = ce_gird.entity_id',
                ['ce_gird.agency_id']
            );
        }

        return $this;
    }

    /**
     * @param $field
     * @param $condition
     * @return $this|\Magento\Customer\Model\ResourceModel\Grid\Collection|Collection
     */
    public function addFieldToFilter($field, $condition = null)
    {
        if ($field === "agency_id") {
            $field = 'ce_gird.' . $field;
        }
        parent::addFieldToFilter($field, $condition);
        return $this;
    }
}

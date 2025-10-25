<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchRevertableInterface;
use Magento\Sales\Model\Order;

class AddProcessingOrderStatusToCompleteState implements DataPatchInterface, PatchRevertableInterface
{
    /**
     * @var ModuleDataSetupInterface
     */
    protected ModuleDataSetupInterface $moduleDataSetup;

    /**
     * AddShippedOrderStatus constructor.
     * @param ModuleDataSetupInterface $moduleDataSetup
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
    }

    /**
     * @inheritDoc
     */
    public function apply()
    {
        $states = [
            [
                'status' => Order::STATE_PROCESSING,
                'state' => Order::STATE_COMPLETE,
                'is_default' => 0,
                'visible_on_front' => 1,
            ],
        ];

        $this->moduleDataSetup->getConnection()->insertMultiple(
            $this->moduleDataSetup->getTable('sales_order_status_state'),
            $states
        );

        return $this;
    }

    /**
     * @inheritDoc
     */
    public function revert(): void
    {
        $adapter = $this->moduleDataSetup->getConnection();
        $adapter->delete(
            $this->moduleDataSetup->getTable('sales_order_status_state'),
            $adapter->quoteInto('status = ?', Order::STATE_PROCESSING)
        );
    }

    /**
     * @inheritDoc
     */
    public function getAliases(): array
    {
        return [];
    }

    /**
     * @inheritDoc
     */
    public static function getDependencies(): array
    {
        return [];
    }
}

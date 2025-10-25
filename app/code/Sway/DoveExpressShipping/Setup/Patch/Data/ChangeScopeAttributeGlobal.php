<?php

namespace Sway\DoveExpressShipping\Setup\Patch\Data;

use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Setup\EavSetup;
use Magento\Catalog\Model\Product;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class ChangeScopeAttributeGlobal implements DataPatchInterface
{

    private $moduleDataSetup;
    private $eavSetupFactory;

    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory          $eavSetupFactory
    )
    {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
    }

    public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $eavSetup->updateAttribute(
            Product::ENTITY,
            'sway_allow_shipping_methods',
            [
                'is_global' => \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_GLOBAL
            ]
        );
        $eavSetup->updateAttribute(
            Product::ENTITY,
            'sway_dove_express_pickup_store',
            [
                'is_global' => \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_GLOBAL
            ]
        );
        $eavSetup->updateAttribute(
            Product::ENTITY,
            'short_description',
            [
                'is_global' => \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_GLOBAL
            ]
        );
        $eavSetup->updateAttribute(
            Product::ENTITY,
            'description',
            [
                'is_global' => \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_GLOBAL
            ]
        );
        $eavSetup->updateAttribute(
            Product::ENTITY,
            'status',
            [
                'is_global' => \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_GLOBAL
            ]
        );
        $eavSetup->updateAttribute(
            Product::ENTITY,
            'name',
            [
                'is_global' => \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_GLOBAL
            ]
        );
        $eavSetup->updateAttribute(
            Product::ENTITY,
            'visibility',
            [
                'is_global' => \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_GLOBAL
            ]
        );
        $eavSetup->updateAttribute(
            Product::ENTITY,
            'deposit_amount',
            [
                'is_global' => \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_GLOBAL
            ]
        );
        $eavSetup->updateAttribute(
            Product::ENTITY,
            'deposit_type',
            [
                'is_global' => \Magento\Catalog\Model\ResourceModel\Eav\Attribute::SCOPE_GLOBAL
            ]
        );

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    /**
     * @inheritDoc
     */
    public function revert(): void
    {
        $this->moduleDataSetup->getConnection()->startSetup();

        /** @var EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $eavSetup->updateAttribute( Product::ENTITY, 'short_description', 'is_global', '0');
        $eavSetup->updateAttribute( Product::ENTITY, 'short_description', 'is_global', '0');
        $this->moduleDataSetup->getConnection()->endSetup();
    }

    public static function getDependencies()
    {
        return [];
    }

    public function getAliases()
    {
        return [];
    }
}

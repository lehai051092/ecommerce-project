<?php
namespace Sway\MobileLogin\Setup\Patch\Data;

use Magento\Customer\Model\Customer;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Customer\Setup\CustomerSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchVersionInterface;

class AddMobileNumber implements DataPatchInterface
{
    /**
     * @var CustomerSetupFactory
     */
     protected $customerSetupFactory;
    /**
     * @var
     */
     protected $moduleDataSetup;
    /**
     * @var ModuleDataSetupInterface
     */
     protected $setup;
     const MOBILENUMBER = 'mobilenumber';

    /**
     * @param CustomerSetupFactory $customerSetupFactory
     * @param ModuleDataSetupInterface $moduleDataSetup
     */
    public function __construct(\Magento\Customer\Setup\CustomerSetupFactory $customerSetupFactory, ModuleDataSetupInterface $moduleDataSetup)
    {
        $this->customerSetupFactory = $customerSetupFactory;
        $this->setup = $moduleDataSetup;
    }

    /**
     * @return void
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Validator\ValidateException
     */
    public function apply()
    {
        $customerSetup = $this->customerSetupFactory->create(['setup' => $this->setup]);

            $customerSetup->addAttribute(
                Customer::ENTITY,
                'mobilenumber',
                [
                'type' => 'varchar',
                'label' => 'Mobile Number',
                'input' => 'text',
                'frontend_class' => 'validate-zero-or-greater validate-number',
                'class' => '',
                'source' => '',
                'backend' => (\Magento\Eav\Model\Entity\Attribute\Backend\ArrayBackend::class),
                'sort_order' => 100,
                'system' => false,
                'visible' => true,
                'required' => false,
                'user_defined' => false,
                'searchable' => true,
                'filterable' => true,
                'comparable' => true,
                'visible_on_front' => true,
                'unique' => false,
                'apply_to' => ''
                ]
            );

        // add attribute to form
        /** @var  $attribute */
        $attribute = $customerSetup->getEavConfig()->getAttribute(Customer::ENTITY, 'mobilenumber');
            $used_in_forms = [
                'adminhtml_customer',
                'checkout_register',
                'customer_account_create',
                'customer_account_edit',
                "adminhtml_checkout"
            ];

        $attribute->setData('used_in_forms', $used_in_forms)
            ->setData("is_used_for_customer_segment", true)
            ->setData("is_system", 0)
            ->setData("is_user_defined", 1)
            ->setData("is_visible", 1)
            ->setData("sort_order", 100);
        $attribute->save();
    }
    public static function getDependencies()
    {
        return [];
    }

    public function revert()
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        $customerSetup = $this->customerSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $customerSetup->removeAttribute(\Magento\Customer\Model\Customer::ENTITY, 'mobilenumber');

        $this->moduleDataSetup->getConnection()->endSetup();
    }

    /**
     * {@inheritdoc}
     */
    public function getAliases()
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public static function getVersion()
    {
        return '3.0.6';
    }

}

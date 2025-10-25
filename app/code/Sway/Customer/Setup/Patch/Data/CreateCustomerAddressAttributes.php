<?php
declare(strict_types=1);

namespace Sway\Customer\Setup\Patch\Data;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\StateException;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Customer\Api\AddressMetadataInterface;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Customer\Setup\CustomerSetupFactory;
use Magento\Framework\Validator\ValidateException;

/**
 * Class Sway\Customer\Setup\Patch\Data\CreateCustomerAddressFields
 */
class CreateCustomerAddressAttributes implements DataPatchInterface
{
    /**
     * @var EavSetupFactory
     */
    private $eavSetupFactory;

    /**
     * @var ModuleDataSetupInterface
     */
    private $moduleDataSetup;

    /**
     * EAV Config data.
     *
     * @var EavConfig
     */
    private $eavConfig;

    /**
     * @var CustomerSetupFactory
     */
    protected $customerSetupFactory;

    /**
     * Constructor Initialize
     *
     * @param EavSetupFactory $eavSetupFactory
     * @param EavConfig $eavConfig
     * @param CustomerSetupFactory $customerSetupFactory
     * @param ModuleDataSetupInterface $moduleDataSetup
     */
    public function __construct(
        EavSetupFactory $eavSetupFactory,
        EavConfig $eavConfig,
        CustomerSetupFactory $customerSetupFactory,
        ModuleDataSetupInterface $moduleDataSetup
    ) {
        $this->eavConfig = $eavConfig;
        $this->eavSetupFactory = $eavSetupFactory;
        $this->customerSetupFactory = $customerSetupFactory;
        $this->moduleDataSetup = $moduleDataSetup;
    }

    /**
     * Do Upgrade
     *
     * @return void
     */
    public function apply()
    {
        $AttributeData = [
            [
                'code' => 'province_code',
                'label' => 'Province',
                'source' => \Sway\Customer\Model\Address\Attribute\Source\ProvinceCode::class,
                'backend' => \Sway\Customer\Model\Address\Attribute\Backend\ProvinceCode::class,
                'frontend' => \Sway\Customer\Model\Address\Attribute\Frontend\ProvinceCode::class,
                'position' => 51
            ],
            [
                'code' => 'district_code',
                'label' => 'District',
                'source' => \Sway\Customer\Model\Address\Attribute\Source\DistrictCode::class,
                'backend' => \Sway\Customer\Model\Address\Attribute\Backend\DistrictCode::class,
                'frontend' => \Sway\Customer\Model\Address\Attribute\Frontend\DistrictCode::class,
                'position' => 52
            ],
            [
                'code' => 'ward_code',
                'label' => 'Ward',
                'source' => \Sway\Customer\Model\Address\Attribute\Source\WardCode::class,
                'backend' => \Sway\Customer\Model\Address\Attribute\Backend\WardCode::class,
                'frontend' => \Sway\Customer\Model\Address\Attribute\Frontend\WardCode::class,
                'position' => 53
            ]
        ];

        foreach ($AttributeData as $attribute) {
            $this->createAddressAttribute($attribute);
        }

    }

    /**
     * @param  array $data
     * @return void
     * @throws LocalizedException
     * @throws StateException
     * @throws ValidateException
     */
    protected function createAddressAttribute($data)
    {
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);

        $eavSetup->addAttribute(
            AddressMetadataInterface::ENTITY_TYPE_ADDRESS,
            $data['code'],
            [
                'label' => $data['label'],
                'input' => 'select',
                'type' => 'static',
                'source' => $data['source'] ?? '',
                'required' => false,
                'position' => $data['position'] ?? 100,
                'visible' => true,
                'visible_on_front' => true,
                'system' => false,
                'is_used_in_grid' => false,
                'is_visible_in_grid' => false,
                'is_filterable_in_grid' => false,
                'is_searchable_in_grid' => false,
                'frontend_input' => 'select',
                'backend' => $data['backend'] ?? '',
                'frontend' => $data['frontend'] ?? '',
            ]
        );

        $attribute = $this->eavConfig->getAttribute(
            AddressMetadataInterface::ENTITY_TYPE_ADDRESS,
            $data['code']
        );

        $attribute->setData(
            'used_in_forms',
            ['adminhtml_customer_address', 'customer_address_edit']
        );
        $attribute->save();
    }

    /**
     * Get aliases
     *
     * @return array
     */
    public function getAliases()
    {
        return [];
    }

    /**
     * Get dependencies
     *
     * @return array
     */
    public static function getDependencies()
    {
        return [];
    }
}

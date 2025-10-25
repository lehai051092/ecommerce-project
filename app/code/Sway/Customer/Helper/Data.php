<?php
declare(strict_types=1);

namespace Sway\Customer\Helper;

use Magento\Customer\Model\ResourceModel\Address\CollectionFactory as AddressCollectionFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Model\ScopeInterface;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\Collection;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as VietnamLocationCollectionFactory;

/**
 * Class Sway\Customer\Helper\Data
 */
class Data extends AbstractHelper
{
    public const EXCLUDE_PROVINCE_CODES = 'sway_customer/product/exclude_province';
    public const EXCLUDE_DISTRICT_CODES = 'sway_customer/product/exclude_district';
    public const EXCLUDE_WARD_CODES = 'sway_customer/product/exclude_ward';
    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;
    /**
     * @var VietnamLocationCollectionFactory
     */
    protected $vietnamLocationCollectionFactory;

    /**
     * @var AddressCollectionFactory
     */
    protected $addressCollectionFactory;

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param VietnamLocationCollectionFactory $vietnamLocationCollectionFactory
     * @param AddressCollectionFactory $addressCollectionFactory
     * @param Context $context
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig,
        VietnamLocationCollectionFactory $vietnamLocationCollectionFactory,
        AddressCollectionFactory $addressCollectionFactory,
        Context $context
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->vietnamLocationCollectionFactory = $vietnamLocationCollectionFactory;
        $this->addressCollectionFactory = $addressCollectionFactory;
        parent::__construct($context);
    }

    /**
     * @param string $path
     * @return mixed
     */
    protected function getConfigValue($path)
    {
        return $this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE);
    }

    /**
     * @param string $type
     * @return Collection
     */
    public function getProvinceDataByType($type)
    {
        return $this->vietnamLocationCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeProvinceCode()])
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeDistrictCode()])
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeWardCode()])
            ->addFieldTofilter('type', $type);
    }

    /**
     * @param string $provinceCode
     * @return Collection
     */
    public function getDataOfProvince($provinceCode, $type)
    {
        return $this->vietnamLocationCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeProvinceCode()])
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeDistrictCode()])
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeWardCode()])
            ->addFieldTofilter('province_code', $provinceCode)
            ->addFieldTofilter('type', $type);
    }


//    /**
//     * @param $provinceCode
//     * @return Collection
//     */
//    public function getWardsOfProvince($provinceCode)
//    {
//        return $this->collectionFactory->create()
//            ->addFieldToSelect('*')
//            ->addFieldTofilter('codename', ['nin' => $this->getExcludeProvinceCode()])
//            ->addFieldTofilter('codename', ['nin' => $this->getExcludeDistrictCode()])
//            ->addFieldTofilter('codename', ['nin' => $this->getExcludeWardCode()])
//            ->addFieldTofilter('province_code', $provinceCode)
//            ->addFieldTofilter('type', 'ward');
//    }

    /**
     * @param $districtCode
     * @return Collection
     */
    public function getWardsOfDistricts($districtCode)
    {
        return $this->vietnamLocationCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeProvinceCode()])
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeDistrictCode()])
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeWardCode()])
            ->addFieldTofilter('ward_code', $districtCode)
            ->addFieldTofilter('type', 'ward');
    }

    /**
     * @param $districtCode
     * @return Collection
     */
    public function getWardsOfProvince($districtCode)
    {
        return $this->vietnamLocationCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeProvinceCode()])
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeDistrictCode()])
            ->addFieldTofilter('codename', ['nin' => $this->getExcludeWardCode()])
            ->addFieldTofilter('ward_code', $districtCode)
            ->addFieldTofilter('type', 'ward');
    }

    /**
     * @return string[]
     */
    public function getExcludeProvinceCode()
    {
        $config = $this->getConfigValue(self::EXCLUDE_PROVINCE_CODES) ?: '';

        $config = preg_replace('/\s+/', '', $config);
        return explode(',', $config);
    }

    /**
     * @return string[]
     */
    public function getExcludeDistrictCode()
    {
        $config = $this->getConfigValue(self::EXCLUDE_DISTRICT_CODES) ?: '';

        $config = preg_replace('/\s+/', '', $config);
        return explode(',', $config);
    }

    /**
     * @return string[]
     */
    public function getExcludeWardCode()
    {
        $config = $this->getConfigValue(self::EXCLUDE_WARD_CODES) ?: '';

        $config = preg_replace('/\s+/', '', $config);
        return explode(',', $config);
    }

    /**
     * @param $customerId
     * @return \Magento\Customer\Model\ResourceModel\Address\Collection|AbstractDb
     * @throws LocalizedException
     */
    public function getAddressesByCustomerId($customerId)
    {
        return $this->addressCollectionFactory->create()
            ->addAttributeToSelect('*')
            ->addFieldToFilter('parent_id', $customerId);
    }
}

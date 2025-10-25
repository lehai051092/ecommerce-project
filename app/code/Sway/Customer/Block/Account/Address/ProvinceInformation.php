<?php
declare(strict_types=1);

namespace Sway\Customer\Block\Account\Address;

use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Sway\Customer\Helper\Data;
use Sway\VietnamLocation\Api\Data\VietnamLocationInterface;

/**
 * Class Sway\Customer\Block\Account\Address\ProvinceInformation
 */
class ProvinceInformation extends Template
{
    /**
     * @var AddressRepositoryInterface
     */
    protected $addressRepository;

    /**
     * @var SessionFactory
     */
    protected $sessionFactory;

    /**
     * @var \Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @var \Magento\Customer\Api\Data\AddressInterface
     */
    private $_address;

    /**
     * @param SessionFactory $sessionFactory
     * @param AddressRepositoryInterface $addressRepository
     * @param Data $helper
     * @param Context $context
     * @param array $data
     */
    public function __construct(
        SessionFactory             $sessionFactory,
        AddressRepositoryInterface $addressRepository,
        Data                       $helper,
        Template\Context           $context,
        array                      $data = []
    ) {
        $this->sessionFactory = $sessionFactory;
        $this->addressRepository = $addressRepository;
        $this->helper = $helper;
        parent::__construct($context, $data);
    }

    /**
     * @return \Magento\Customer\Api\Data\AddressInterface|null
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getCurrentAddress()
    {
        $this->_address = null;
        if ($addressId = $this->getRequest()->getParam('id')) {
            try {
                $this->_address = $this->addressRepository->getById($addressId);
                if ($this->_address->getCustomerId() != $this->sessionFactory->create()->getCustomerId()) {
                    $this->_address = null;
                }
            } catch (NoSuchEntityException $e) {
                $this->_address = null;
            }
        }
        return $this->_address;
    }

    /**
     * @return string
     * @throws LocalizedException
     */
    public function getJsLayout()
    {
        if ($this->getCurrentAddress()) {
            $provinceCode = $this->_address->getCustomAttribute('province_code');
            $provinceCode = $provinceCode ? $provinceCode->getValue() : '';
            if ($provinceCode) {
                $this->jsLayout['components']['province-information']['children']['province_code']['defaultValue'] = $provinceCode;
            }

            $districtCode = $this->_address->getCustomAttribute('district_code');
            $districtCode = $districtCode ? $districtCode->getValue() : '';
            $wardCode = $this->_address->getCustomAttribute('ward_code');
            $wardCode = $wardCode ? $wardCode->getValue() : '';

            if ($provinceCode && $districtCode && $wardCode) {
                $defaultDistrictOptions = $this->getDistrictsOfProvince($provinceCode);
                $defaultWardOptions = $this->getWardOfDistricts($provinceCode);
                $this->jsLayout['components']['province-information']['children']['district_code']['defaultValue'] = $districtCode;
                $this->jsLayout['components']['province-information']['children']['district_code']['defaultOptions'] = $defaultDistrictOptions;
                $this->jsLayout['components']['province-information']['children']['ward_code']['defaultValue'] = $wardCode;
                $this->jsLayout['components']['province-information']['children']['ward_code']['defaultOptions'] = $defaultWardOptions;
            }
        }

        return parent::getJsLayout();
    }

    /**
     * @return false|string
     */
    public function getProvinceDataJson()
    {
        $data = [
            'province' => $this->getProvinceDataByType('province'),
            'district' => $this->getProvinceDataByType('district'),
            'ward' => $this->getProvinceDataByType('ward')
        ];
        return json_encode($data);
    }

    /**
     * @param $type
     * @return array
     */
    public function getProvinceDataByType($type)
    {
        $provinces = $this->helper->getProvinceDataByType($type);
        $result = [
            [
                'label' => ' ',
                'value' => ''
            ]
        ];

        /** @var VietnamLocationInterface $province */
        foreach ($provinces as $province) {
            $result[] = [
                'label' => $province->getName(),
                'value' => $province->getCode(),
                'id' => $province->getVietnamlocationId(),
                'parent_id' => $province->getParentId(),
                'province_code' => $province->getProvinceCode(),
                'district_code' => $province->getDistrictCode() ?? 0
            ];
        }

        return $result;
    }

    /**
     * @param  string $provinceCode
     * @return array
     */
    public function getDistrictsOfProvince($provinceCode)
    {
        $districts = $this->helper->getDataOfProvince($provinceCode,'district');
        $result = [
            [
                'label' => ' ',
                'value' => ''
            ]
        ];

        /** @var VietnamLocationInterface $district */
        foreach ($districts as $district) {
            $result[] = [
                'label' => $district->getName(),
                'value' => $district->getCode(),
                'id' => $district->getVietnamlocationId(),
                'parent_id' => $district->getParentId(),
                'province_code' => $district->getProvinceCode()
            ];
        }

        return $result;
    }

    /**
     * @param  string $provinceCode
     * @return array
     */
    public function getWardOfDistricts($provinceCode)
    {
        $wards =  $this->helper->getDataOfProvince($provinceCode,'ward');
        $result = [
            [
                'label' => ' ',
                'value' => ''
            ]
        ];

        /** @var VietnamLocationInterface $ward */
        foreach ($wards as $ward) {
            $result[] = [
                'label' => $ward->getName(),
                'value' => $ward->getCode(),
                'id' => $ward->getVietnamlocationId(),
                'parent_id' => $ward->getParentId(),
                'province_code' => $ward->getProvinceCode()
            ];
        }

        return $result;
    }

}

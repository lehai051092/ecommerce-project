<?php

namespace Sway\AddressPopup\Block\Address;

use Magento\Framework\View\Element\Template;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\Collection;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as LocationCollectionFactory;

class Create extends \Magento\Framework\View\Element\Template
{

    /**
     * @var LocationCollectionFactory
     */
    public $locationCollectionFactory;

    /**
     * @param Template\Context $context
     * @param LocationCollectionFactory $locationCollectionFactory
     * @param \Magento\Framework\Registry $registry
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        LocationCollectionFactory $locationCollectionFactory,
        \Magento\Framework\Registry $registry,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->_registry = $registry;
        $this->locationCollectionFactory = $locationCollectionFactory;
    }

     public function modifyData() {
        $province = $district= $ward = $region = [];
        $locationAssign = $this->getCurrentProduct()->getSwayVietnamLocation();

        $collectionFilterByLocationAssign = $this->locationCollectionFactory->create();

        $collectionFilterByLocationAssign->addFieldToFilter('vietnamlocation_id',['in'=> $locationAssign]);

         $allData = $this->locationCollectionFactory->create();
         if ($collectionFilterByLocationAssign->getSize()) {
             $regionAssign = $provinceAssign = $districtAssign =  [];
            foreach ($collectionFilterByLocationAssign as $locationDetail) {
                switch ($locationDetail->getType()) {
                    case "regions" :
                        $regionAssign['entity_id'][$locationDetail->getVietnamlocationId()] = $locationDetail->getVietnamlocationId();
                        $regionAssign['parent'][$locationDetail->getVietnamlocationId()] = $locationDetail->getVietnamlocationId();
                        break;
                    case "province" :
                        $provinceAssign['entity_id'][] = $locationDetail->getCode();
                        $provinceAssign['parent'][$locationDetail->getVietnamlocationId()] = $locationDetail->getParentId();
                        break;
                    case "district" :
                        $districtAssign['entity_id'][ $locationDetail->getVietnamlocationId()] = $locationDetail->getCode();
                        $districtAssign['parent'][$locationDetail->getVietnamlocationId()] = $locationDetail->getProvinceCode();
                        break;
                    default:
                        break;
                }
            }
            if ($regionAssign) {
                $allData->getSelect()->orWhere("region_code IN(".implode(',',$regionAssign['entity_id']).")");
            }
            if ($provinceAssign) {
                $allData->getSelect()->orWhere("province_code IN(".implode(',',$provinceAssign['entity_id']).")");
                $allData->getSelect()->orWhere("code IN(".implode(',',$provinceAssign['entity_id']).") and type = 'province'");
            }
            if ($districtAssign) {
                $allData->getSelect()->orWhere("district_code IN(".implode(',',$districtAssign['entity_id']).")");
                $allData->getSelect()->orWhere("code IN(".implode(',',$districtAssign['entity_id']).") and type IN('district','province')");
                $allData->getSelect()->orWhere("code IN(".implode(',',$districtAssign['parent']).") and type = 'province'");
            }
        }
         foreach ($allData as $location){
             switch ($location->getType()) {
                 case "regions" :
                     $this->formatLocation($location,$region);
                     break;
                 case "province" :
                     $this->formatLocation($location,$province);
                     break;
                 case "district" :
                     $this->formatLocation($location,$district);
                     break;
                 case "ward" :
                     $this->formatLocation($location,$ward);
                     break;
             }
         }
         return json_encode([
             'region'=> $region,
             'province'=> $province,
             'district'=> $district,
             'ward'=> $ward
         ]);
     }

    /**
     * @return Collection
     */

    public function getAllLocation() {
            return $this->locationCollectionFactory->create();
    }

    /**
     * @param $location
     * @param $dataUpdate
     * @return array
     */
     public function formatLocation($location, &$dataUpdate) {
        return $dataUpdate[] = [
            'id' => $location->getId(),
            'parent_id' => $location->getParentId(),
            'name' => $location->getName(),
            'type' => $location->getType(),
            'codename'=> $location->getCodename(),
            'code' => $location->getCode()
        ];
     }
    public function getCurrentProduct()
    {
        return $this->_registry->registry('current_product');
    }

}

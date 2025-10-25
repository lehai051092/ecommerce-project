<?php
declare(strict_types=1);

namespace Sway\AddressPopup\Block\Customer;

use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template;
use Magento\Customer\Model\SessionFactory;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as LocationCollectionFactory;

class Address extends Template
{
    /**
     * @var SessionFactory
     */
    protected $customerSession;
    /**
     * @var \Magento\Customer\Model\CustomerFactory
     */
    protected $customerFactory;
    /**
     * @var Registry
     */
    protected $registry;

    protected $locationCollectionFactory;

    public function __construct(
        Template\Context $context,
        SessionFactory $customerSession,
        \Magento\Customer\Model\CustomerFactory $customerFactory,
        Registry $registry,
        LocationCollectionFactory $locationCollectionFactory,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->customerSession = $customerSession;
        $this->customerFactory = $customerFactory;
        $this->locationCollectionFactory = $locationCollectionFactory;
        $this->_registry = $registry;
    }
    public function getCustomer(){
        return  $this->customerSession->create()->getCustomer();
    }
    public function getAddressCollection() {
        $customer = $this->getCustomer();
        $customerAddressLocation = $customer->getAddressCollection();
        $customerAddressLocation->addFieldToFilter('parent_id',$customer->getId());
        $locationAssign = $this->getCurrentProduct()->getSwayVietnamLocation();
        $collectionFilterByLocationAssign = $this->locationCollectionFactory->create();
        $collectionFilterByLocationAssign->addFieldToFilter('vietnamlocation_id',['in'=> $locationAssign]);
        if ($collectionFilterByLocationAssign->getSize()) {
            $regionAssign = $provinceAssign = $districtAssign = $wardAssign = [];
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
                        $districtAssign['parent'][$locationDetail->getVietnamlocationId()] = $locationDetail->getParentId();
                        break;
                    case "ward" :
                        $wardAssign['entity_id'][ $locationDetail->getVietnamlocationId()] = $locationDetail->getCode();
                        $wardAssign['parent'][$locationDetail->getVietnamlocationId()] = $locationDetail->getParentId();
                        break;
                    default:
                        break;
                }
            }
            $condition = [];
            if ($regionAssign) {
//                $condition[] = "region_code IN(".implode(',',$regionAssign['entity_id']).")";
            }
            if ($provinceAssign) {
                $condition[]= "province_code IN(".implode(',',$provinceAssign['entity_id']).")";
            }
            if ($districtAssign) {
                $condition[]= "district_code IN(".implode(',',$districtAssign['entity_id']).")";
            }
            if ($wardAssign) {
                $condition[]= "ward_code IN(".implode(',',$wardAssign['entity_id']).")";
            }
            if ($condition) {
                $customerAddressLocation->getSelect()->where(implode(" or ",$condition));
            }
        }
        return $customerAddressLocation;
    }

    public function getAddress()
    {
       return $this->getAddressCollection()->getData();
    }
    public function getDefaultAddress() {
        $defaultAddress = null ;
        if ($this->customerSession->create()->isLoggedIn()) {
            if ($this->getCustomer()->getDefaultShippingAddress()) {
                $defaultAddress =  $this->getCustomer()->getDefaultShippingAddress();
            } else {
                $defaultAddress = $this->getAddressCollection()->getFirstItem();
            }
        }
        if ($defaultAddress) {
            return $defaultAddress->getId();
        }
        return null;
    }
    public function getCurrentProduct()
    {
        return $this->_registry->registry('current_product');
    }
}

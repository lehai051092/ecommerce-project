<?php
namespace Sway\MobileLogin\Helper;

use Magento\Customer\Model\Config\Share as ConfigShare;
use Magento\Store\Model\ScopeInterface;


class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    const MobileLogin_GENERAL_ENABLED = 'mobile_login/general/enable';
    const MobileLogin_GENERAL_LGGINMODE = 'mobile_login/general/login_mode';

    protected $_storeManager;
    protected $filterBuilder;
    protected $searchCriteriaBuilder;
    protected $customerRepository;
    protected $_customerFactory;

    public function __construct(\Magento\Framework\App\Helper\Context $context,
                                \Magento\Store\Model\StoreManagerInterface $storeManager,
                                \Magento\Framework\Api\FilterBuilder $filterBuilder,
                                \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder,
                                \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
                                \Magento\Customer\Model\CustomerFactory $customerFactory
    )
    {
        $this->_storeManager = $storeManager;
        $this->filterBuilder = $filterBuilder;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->customerRepository = $customerRepository;
        $this->_customerFactory = $customerFactory;
        parent::__construct($context);
    }

    public function checkCustomerExists($fieldValue, $fieldType = "mobile")
    {
        $collection = $this->_customerFactory->create()->getCollection();
        if ($fieldType == "mobile") {
            $collection->addFieldToFilter("mobilenumber", $fieldValue);
        }

        if ($fieldType == "email") {
            $collection->addFieldToFilter("email", $fieldValue);
        }
        return $collection;
    }



    public function getStoreid()
    {
        return $this->_storeManager->getStore()->getId();
    }

    public function isEnabled()
    {
        return $this->scopeConfig->getValue(self::MobileLogin_GENERAL_ENABLED,
                ScopeInterface::SCOPE_STORE,
                $this->getStoreid());
    }

    public function getLoginMode()
    {
        return $this->scopeConfig->getValue(self::MobileLogin_GENERAL_LGGINMODE,
            ScopeInterface::SCOPE_STORE,
            $this->getStoreid());
    }

    public function getCustomerShareScope()
    {
        return $this->scopeConfig->getValue(ConfigShare::XML_PATH_CUSTOMER_ACCOUNT_SHARE,
            ScopeInterface::SCOPE_STORE,
            $this->getStoreid()
        );
    }

    public function filterWebsiteShare()
    {
        if ($this->getCustomerShareScope() == ConfigShare::SHARE_WEBSITE) {
            return $this->filterBuilder
                ->setField('website_id')
                ->setConditionType('eq')
                ->setValue($this->_storeManager->getStore()->getWebsiteId())
                ->create();
        }
        return false;
    }

    public function getByMobilenumber(string $mobilenumber)
    {
        $websiteIdFilter[] = $this->filterWebsiteShare();

        // Add customer attribute filter
        $customerFilter[] = $this->filterBuilder
            ->setField(\Sway\MobileLogin\Setup\Patch\Data\AddMobileNumber::MOBILENUMBER)
            ->setConditionType('eq')
            ->setValue($mobilenumber)
            ->create();

        // Build search criteria
        $searchCriteriaBuilder = $this->searchCriteriaBuilder->addFilters($customerFilter);
        if (!empty($websiteIdFilter)) {
            $searchCriteriaBuilder->addFilters($websiteIdFilter);
        }
        $searchCriteria = $searchCriteriaBuilder->create();

        // Retrieve customer collection.
        $collection = $this->customerRepository->getList($searchCriteria);
        if ($collection->getTotalCount() == 1) {
            // Return first occurrence.
            $accounts = $collection->getItems();
            return reset($accounts);
        }
        return false;
    }
}

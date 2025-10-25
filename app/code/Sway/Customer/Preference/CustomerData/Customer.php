<?php
declare(strict_types=1);

namespace Sway\Customer\Preference\CustomerData;

use Magento\Customer\Helper\Session\CurrentCustomer;
use Magento\Customer\Helper\View;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Asset\Repository;
use Magento\Store\Model\StoreManagerInterface;
use Webkul\Marketplace\Model\ResourceModel\Seller\CollectionFactory as CollectionSellerFactory;

class Customer extends \Magento\Customer\CustomerData\Customer
{
    /**
     * @var View
     */
    private View $customerViewHelper;

    /**
     * @var StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;

    /**
     * @var Repository
     */
    private Repository $assetRepository;
    /**
     * @var CollectionSellerFactory
     */
    public $collectionSellerFactory;

    /**
     * @param CurrentCustomer $currentCustomer
     * @param View $customerViewHelper
     * @param StoreManagerInterface $storeManager
     * @param Repository $assetRepository
     * @param CollectionSellerFactory $collectionSellerFactory
     */
    public function __construct(
        CurrentCustomer         $currentCustomer,
        View                    $customerViewHelper,
        StoreManagerInterface   $storeManager,
        Repository              $assetRepository,
        CollectionSellerFactory $collectionSellerFactory
    )
    {
        parent::__construct($currentCustomer, $customerViewHelper);
        $this->customerViewHelper = $customerViewHelper;
        $this->storeManager = $storeManager;
        $this->assetRepository = $assetRepository;
        $this->collectionSellerFactory = $collectionSellerFactory;
    }

    /**
     * {@inheritdoc}
     * @throws NoSuchEntityException
     */
    public function getSectionData()
    {
        if (!$this->currentCustomer->getCustomerId()) {
            return [];
        }
        $customerId = $this->currentCustomer->getCustomerId();
        $customer = $this->currentCustomer->getCustomer();
        $model = $this->collectionSellerFactory->create()
            ->addFieldToFilter('seller_id', $customerId)
            ->addFieldToFilter('store_id', 0)
            ->addFieldToFilter('is_seller', 1);
        $isSeller = count($model) > 0;
        return [
            'fullname' => $this->customerViewHelper->getCustomerName($customer),
            'sway_fullname' => $customer->getFirstname() . ' ' . $customer->getLastname(),
            'sway_avatar_src' => $this->getCustomerImageUrl($customer),
            'firstname' => $customer->getFirstname(),
            'websiteId' => $customer->getWebsiteId(),
            'is_seller' => $isSeller,
            'display_avatar' => substr($this->stripVN($customer->getFirstname()), 0, 1) . substr($this->stripVN($customer->getLastname()), 0, 1),
        ];
    }

    /**
     * @param $customer
     * @return string
     * @throws NoSuchEntityException
     */
    private function getCustomerImageUrl($customer)
    {
        $mediaUrl = $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA);
        $customerUrl = $customer->getCustomAttribute('sway_customer_profile_picture');

        if ($customerUrl) {
            return $mediaUrl . $customerUrl->getValue();
        }

        return $this->assetRepository->getUrl('Sway_Customer::images/no-profile-photo.jpg');
    }

    private function stripVN($str)
    {
        $str = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $str);
        $str = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $str);
        $str = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $str);
        $str = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $str);
        $str = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $str);
        $str = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $str);
        $str = preg_replace("/(đ)/", 'd', $str);
        $str = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $str);
        $str = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $str);
        $str = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $str);
        $str = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $str);
        $str = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $str);
        $str = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $str);
        $str = preg_replace("/(Đ)/", 'D', $str);

        return $str;
    }
}

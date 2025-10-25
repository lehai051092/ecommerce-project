<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Rest;

use Exception;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\HTTP\Client\Curl;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Magento\Framework\Logger\Monolog;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as VietnamLocationCollectionFactory;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory as PickupCollectionFactory;
use Webkul\Marketplace\Helper\Data;
use Webkul\Marketplace\Model\ResourceModel\Orders\CollectionFactory as WebkulOrdersCollectionFactory;

abstract class Rest
{
    /**
     * @var Curl
     */
    protected Curl $curl;

    /***
     * @var DoveExpressConfig
     */
    protected DoveExpressConfig $doveExpressConfig;

    /**
     * @var Monolog
     */
    protected Monolog $logger;

    /**
     * @var AddressRepositoryInterface
     */
    protected AddressRepositoryInterface $addressRepository;

    /**
     * @var VietnamLocationCollectionFactory
     */
    protected VietnamLocationCollectionFactory $vietnamCollectionFactory;

    /**
     * @var PickupCollectionFactory
     */
    protected PickupCollectionFactory $pickupCollectionFactory;

    /**
     * @var CustomerRepositoryInterface
     */
    protected CustomerRepositoryInterface $customerRepository;

    /**
     * @var WebkulOrdersCollectionFactory
     */
    protected WebkulOrdersCollectionFactory $webkulOrdersCollection;

    /**
     * @var Data
     */
    protected Data $webkulHelper;

    /**
     * Handler constructor.
     * @param Curl $curl
     * @param DoveExpressConfig $doveExpressConfig
     * @param Monolog $logger
     * @param AddressRepositoryInterface $addressRepository
     * @param VietnamLocationCollectionFactory $vietnamCollectionFactory
     * @param PickupCollectionFactory $pickupCollectionFactory
     * @param CustomerRepositoryInterface $customerRepository
     * @param WebkulOrdersCollectionFactory $webkulOrdersCollection
     * @param Data $webkulHelper
     */
    public function __construct(
        Curl $curl,
        DoveExpressConfig $doveExpressConfig,
        Monolog $logger,
        AddressRepositoryInterface $addressRepository,
        VietnamLocationCollectionFactory $vietnamCollectionFactory,
        PickupCollectionFactory $pickupCollectionFactory,
        CustomerRepositoryInterface $customerRepository,
        WebkulOrdersCollectionFactory $webkulOrdersCollection,
        Data $webkulHelper
    ) {
        $this->curl = $curl;
        $this->doveExpressConfig = $doveExpressConfig;
        $this->logger = $logger;
        $this->addressRepository = $addressRepository;
        $this->vietnamCollectionFactory = $vietnamCollectionFactory;
        $this->pickupCollectionFactory = $pickupCollectionFactory;
        $this->customerRepository = $customerRepository;
        $this->webkulOrdersCollection = $webkulOrdersCollection;
        $this->webkulHelper = $webkulHelper;
    }

    /**
     * @param array $postData
     * @param string $apiEndpoint
     * @return array
     */
    public function sendPostRequest(array $postData, string $apiEndpoint): array
    {
        if (!$this->isApiConfigValid()) {
            return $this->generateErrorResponse(400, 'Missing API information!');
        }

        try {
            $apiUrl = $this->doveExpressConfig->getApiUrl() . $apiEndpoint;
            $token = $this->doveExpressConfig->getToken();
            $this->configureCurl();

            $this->curl->post($apiUrl, array_merge(['token' => $token], $postData));

            $statusCode = $this->curl->getStatus();
            $response = json_decode($this->curl->getBody());

            return $this->generateResponse($statusCode, $response);
        } catch (Exception $exception) {
            return $this->generateErrorResponse(500, 'Unexpected error: ' . $exception->getMessage());
        }
    }

    /**
     * @return bool
     */
    private function isApiConfigValid(): bool
    {
        return $this->doveExpressConfig->isActive() && !empty($this->doveExpressConfig->getApiUrl()) && !empty($this->doveExpressConfig->getToken());
    }

    private function configureCurl(): void
    {
        if ($this->doveExpressConfig->getDisableSslVerification()) {
            $this->curl->setOption(CURLOPT_SSL_VERIFYPEER, false);
        }
    }

    /**
     * @param int $statusCode
     * @param $response
     * @return array
     */
    private function generateResponse(int $statusCode, $response): array
    {
        http_response_code($statusCode);
        return [
            'success' => $statusCode === 200,
            'body' => $response
        ];
    }

    /**
     * @param int $statusCode
     * @param string $message
     * @return array
     */
    private function generateErrorResponse(int $statusCode, string $message): array
    {
        http_response_code($statusCode);
        return [
            'success' => false,
            'message' => __($message)
        ];
    }

    /**
     * @return array
     */
    protected function getDataWithoutPostData()
    {
        if (!$this->doveExpressConfig->isActive()) {
            return [];
        }

        $result = $this->sendPostRequest([]);

        if ($result['success']) {
            if (isset($result['body'])) {
                return $result['body']->data;
            }
        } else {
            if (isset($result['body'])) {
                $this->logger->error($result['body']);
            } else {
                $this->logger->error($result['message']);
            }
        }

        return [];
    }

    /**
     * @param $addressId
     * @return int
     * @throws LocalizedException
     */
    protected function getCustomerAddressCode($addressId)
    {
        $result = 0;
        $customerAddress = $this->addressRepository->getById($addressId);
        $customerWardCode = $customerAddress->getCustomAttribute('ward_code');

        if ($customerWardCode) {
            $customerWardCode = $customerWardCode->getValue();
            $result = $this->handleAddressCode($customerWardCode);
        }

        return $result;
    }

    /**
     * @param $wardCode
     * @return int
     */
    protected function handleAddressCode($wardCode)
    {
        $ward = $this->getWardByWardCode($wardCode);

        if ($ward) {
            $district = $this->getDistrictByParentId($ward->getData('parent_id'));
            return $this->getPickupByCodename($district->getData('codename'))->getData('code');
        }

        return 0;
    }

    /**
     * @param $wardCode
     * @return DataObject
     */
    protected function getWardByWardCode($wardCode)
    {
        return $this->vietnamCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('type', 'ward')
            ->addFieldToFilter('code', $wardCode)
            ->getFirstItem();
    }

    /**
     * @param $provinceCode
     * @return DataObject
     */
    protected function getProvinceByProvinceCode($provinceCode)
    {
        return $this->vietnamCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('type', 'province')
            ->addFieldToFilter('code', $provinceCode)
            ->getFirstItem();
    }

    /**
     * @param $parentId
     * @return DataObject
     */
    protected function getDistrictByParentId($parentId)
    {
        return $this->vietnamCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('type', 'district')
            ->addFieldToFilter('vietnamlocation_id', $parentId)
            ->getFirstItem();
    }

    /**
     * @param $pickupLocationId
     * @return DataObject
     */
    protected function getPickupLocationById($pickupLocationId)
    {
        return $this->pickupCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('pickup_location_id', $pickupLocationId)
            ->getFirstItem();
    }

    /**
     * @param $codename
     * @return DataObject
     */
    protected function getPickupByCodename($codename)
    {
        return $this->pickupCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('codename', ['like' => "%$codename%"])
            ->getFirstItem();
    }

    /**
     * @param $customerId
     * @return CustomerInterface
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    protected function getCustomerById($customerId)
    {
        return $this->customerRepository->getById($customerId);
    }

    /**
     * @param $customer
     * @return string
     */
    protected function getFullNameCustomerById($customer)
    {
        return ($customer) ? $customer->getFirstname() . ' ' . $customer->getLastname() : '';
    }

    /**
     * @param $orderId
     * @return DataObject
     */
    protected function getMarketplaceOrderById($orderId)
    {
        return $this->webkulOrdersCollection->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('order_id', $orderId)
            ->getFirstItem();
    }

    /**
     * @param $sellerId
     * @return DataObject
     */
    protected function getMarketplaceSellerBySellerId($sellerId)
    {
        return $this->webkulHelper->getSellerCollection()
            ->addFieldToSelect('*')
            ->addFieldToFilter('seller_id', $sellerId)->getLastItem();
    }
}

<?php
declare(strict_types=1);

namespace Sway\Checkout\Controller\Address;

use Magento\Checkout\Model\Session;
use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterfaceFactory;
use Magento\Customer\Model\Address\CustomerAddressDataProvider;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\App\Response\Http;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\NotFoundException;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\Webapi\Rest\Request;
use Psr\Log\LoggerInterface;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;
use Sway\Checkout\Helper\Data;

class SaveAddress implements HttpPostActionInterface
{
    const DEFAULT_COUNTRY_ID = 'VN';
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @var Json
     */
    protected $serializer;

    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @var Http
     */
    protected $http;

    /**
     * @var \Magento\Checkout\Model\Session
     */
    private $checkoutSession;

    /**
     * @var MultiShippingInformationManagementInterface
     */
    private $shippingInformationManagement;

    /**
     * @var \Magento\Framework\App\Request\Http
     */
    private $request;

    /**
     * @var JsonFactory
     */
    private $resultJsonFactory;

    /**
     * @var \Magento\Customer\Api\Data\AddressInterfaceFactory
     */
    private $addressInterfaceFactory;

    /**
     * @var AddressRepositoryInterface
     */
    private $addressRepository;

    /**
     * @var \Magento\Customer\Model\SessionFactory
     */
    private $sessionFactory;
    /**
     * @var Data
     */
    private $helper;

    /**
     * @var \Magento\Customer\Model\Address\CustomerAddressDataProvider
     */
    private $customerAddressDataProvider;

    /**
     * @var \Magento\Customer\Api\CustomerRepositoryInterface
     */
    private $customerRepository;

    /**
     * @var \Magento\Checkout\Model\SessionFactory
     */
    private $checkoutSessionFactory;

    /**
     * Constructor
     *
     * @param \Magento\Checkout\Model\SessionFactory $checkoutSessionFactory
     * @param ResourceConnection $connection
     * @param CustomerRepositoryInterface $customerRepository
     * @param CustomerAddressDataProvider $customerAddressDataProvider
     * @param Data $helper
     * @param SessionFactory $sessionFactory
     * @param AddressRepositoryInterface $addressRepository
     * @param AddressInterfaceFactory $addressInterfaceFactory
     * @param JsonFactory $resultJsonFactory
     * @param RequestInterface $request
     * @param MultiShippingInformationManagementInterface $shippingInformationManagement
     * @param PageFactory $resultPageFactory
     * @param LoggerInterface $logger
     */
    public function __construct(
        \Magento\Checkout\Model\SessionFactory $checkoutSessionFactory,
        \Magento\Customer\Api\CustomerRepositoryInterface $customerRepository,
        \Magento\Customer\Model\Address\CustomerAddressDataProvider $customerAddressDataProvider,
        \Sway\Checkout\Helper\Data $helper,
        \Magento\Customer\Model\SessionFactory $sessionFactory,
        AddressRepositoryInterface $addressRepository,
        \Magento\Customer\Api\Data\AddressInterfaceFactory $addressInterfaceFactory,
        JsonFactory $resultJsonFactory,
        \Magento\Framework\App\RequestInterface $request,
        \Sway\Checkout\Api\MultiShippingInformationManagementInterface $shippingInformationManagement,
        PageFactory $resultPageFactory,
        LoggerInterface $logger
    ) {
        $this->checkoutSessionFactory = $checkoutSessionFactory;
        $this->customerRepository = $customerRepository;
        $this->customerAddressDataProvider = $customerAddressDataProvider;
        $this->helper = $helper;
        $this->sessionFactory = $sessionFactory;
        $this->addressRepository = $addressRepository;
        $this->addressInterfaceFactory = $addressInterfaceFactory;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->request = $request;
        $this->shippingInformationManagement = $shippingInformationManagement;
        $this->resultPageFactory = $resultPageFactory;
        $this->logger = $logger;
    }

    public function execute()
    {
        $resultJson = $this->resultJsonFactory->create();
        $response = [
            'message' => __('Success')
        ];
        try {
            $customer = $this->sessionFactory->create()->getCustomer();
            $customer = $this->customerRepository->getById($customer->getId());
            $postData = $this->request->getPost('shippingAddress');
            $customAttribute = $postData['custom_attributes'];
            $quoteItemId = $this->request->getPost('quoteItemId');
            $addressId = $customAttribute['customerAddressId'] ?? null;

            if ($addressId) {
                $address = $this->addressRepository->getById($addressId);
                if ($address->getCustomerId() !== $customer->getId()) {
                    throw new NotFoundException(__('Address not found.'));
                }
            } else {
                $address = $this->addressInterfaceFactory->create();
            }

            $this->validate($postData);


            $cityName = $this->helper->getCityNameByCode($customAttribute['province_code'])->getName();
            $address->setCountryId($postData['country_id'] ?? self::DEFAULT_COUNTRY_ID)
                ->setCustomerId($customer->getId())
                ->setCity($cityName ?? ' ')
                ->setFirstname($postData['firstname'])
                ->setLastname($postData['lastname'])
                ->setStreet($postData['street'])
                ->setTelephone($postData['telephone'])
                ->setCustomAttribute('province_code', $customAttribute['province_code'])
                ->setCustomAttribute('ward_code', $customAttribute['ward_code'] ?? null)
                ->setCustomAttribute('district_code', $customAttribute['district_code']);

            $address = $this->addressRepository->save($address);
            $response['addressId'] = $address->getId();
            if ($quoteItemId) {
                $quote = $this->checkoutSessionFactory->create()->getQuote();
                $this->shippingInformationManagement->saveQuoteItemAddressByAddressId(
                    $quote,
                    $quoteItemId,
                    $address->getId()
                );
            }
            $addresses = $this->customerAddressDataProvider->getAddressDataByCustomer($customer);
            $response['addresses'] = $addresses;
        } catch (LocalizedException $e) {
            $response['message'] = $e->getMessage();
            $resultJson->setHttpResponseCode(400);
        } catch (\Exception $e) {
            $response['message'] = __('Something went wrong');
            $resultJson->setHttpResponseCode(500);
            $this->logger->critical($e);
        }

        return $resultJson->setData($response);
    }

    /**
     * @param  array $postData
     * @return true
     * @throws LocalizedException
     */
    private function validate($postData)
    {
        $requireField = ['firstname', 'lastname', 'telephone', 'street'];
        foreach ($requireField as $fieldName) {
            if (empty($postData[$fieldName])) {
                throw new LocalizedException(__('Missing require field %s', $fieldName));
            }
        }

        $customAttributes = ['province_code', 'district_code'];
        foreach ($customAttributes as $customAttribute) {
            if (empty($postData['custom_attributes'][$customAttribute])) {
                throw new LocalizedException(__('Missing require field %s', $fieldName));
            }
        }
        return true;
    }
}

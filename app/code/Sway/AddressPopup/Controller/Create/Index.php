<?php

namespace Sway\AddressPopup\Controller\Create;

use Magento\Customer\Api\AddressRepositoryInterface;
use Magento\Customer\Api\Data\AddressInterfaceFactory;
use Magento\Customer\Helper\Session\CurrentCustomerAddress;
use Magento\Customer\Model\SessionFactory;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Response\Http;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Result\PageFactory;
use Psr\Log\LoggerInterface;
use Magento\Checkout\Model\Session;
use Magento\Framework\Controller\Result\JsonFactory;

class Index implements HttpPostActionInterface
{

    const DEFAULT_PHONE_NUMBER = "0397514694";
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
     * @var RequestInterface
     */
    protected $request;
    /**
     * @var Session
     */
    protected $session;
    /**
     * @var AddressInterfaceFactory
     */
    protected $addressDataFactory;

    /**
     * @var AddressRepositoryInterface
     */
    protected $addressRepository;
    /**
     * @var SessionFactory
     */
    protected $customerSession;
    /**
     * @var CurrentCustomerAddress
     */
    protected $currentCustomerAddress;
    /**
     * @var JsonFactory
     */
    protected $resultJsonFactory;

    /**
     * @param PageFactory $resultPageFactory
     * @param Json $json
     * @param LoggerInterface $logger
     * @param Http $http
     * @param RequestInterface $request
     * @param Session $session
     * @param AddressRepositoryInterface $addressRepository
     * @param AddressInterfaceFactory $addressDataFactory
     * @param SessionFactory $customerSession
     * @param CurrentCustomerAddress $currentCustomerAddress
     * @param JsonFactory $resultJsonFactory
     */
    public function __construct(
        PageFactory $resultPageFactory,
        Json $json,
        LoggerInterface $logger,
        Http $http,
        RequestInterface $request,
        Session $session,
        AddressRepositoryInterface $addressRepository,
        AddressInterfaceFactory $addressDataFactory,
        SessionFactory $customerSession,
        CurrentCustomerAddress $currentCustomerAddress,
        JsonFactory $resultJsonFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        $this->serializer = $json;
        $this->logger = $logger;
        $this->http = $http;
        $this->request = $request;
        $this->session = $session;
        $this->addressRepository = $addressRepository;
        $this->addressDataFactory = $addressDataFactory;
        $this->customerSession = $customerSession;
        $this->currentCustomerAddress = $currentCustomerAddress;
        $this->resultJsonFactory = $resultJsonFactory;
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\Result\Json|ResultInterface|void
     */
    public function execute()
    {
        $resultJson = $this->resultJsonFactory->create();
        $response = [
            'message' => __('Success')
        ];
            $customer = $this->customerSession->create()->getCustomer();
            $params = $this->request->getParams();
        try {
            $address = $this->addressDataFactory->create();
            $addressDefault = $this->currentCustomerAddress->getDefaultShippingAddress();
            $provinceCode = $params['provinceValue']?? "";
            $districtCode = $params['districtValue']?? "";
            $wardCode = $params['wardValue']?? "";
            $address->setFirstname($params["firstname"])
                ->setLastname($params["lastname"])
                ->setCountryId("VN")
                ->setRegionId("0")
                ->setRegion()
                ->setCity($params["provinceName"])
                ->setPostcode($addressDefault ? $addressDefault->getPostcode(): "10000")
                ->setCustomerId($customer->getId())
                ->setStreet([$params['street'] .", ".$params['wardName'].", ".$params['districtName']])
                ->setTelephone($params["phone"])
                ->setCustomAttribute('province_code', $provinceCode)
                ->setCustomAttribute('district_code', $districtCode)
                ->setCustomAttribute('ward_code', $wardCode);
            $this->addressRepository->save($address);

            $addressList = $customer->getAddressCollection()->addFieldToFilter('parent_id',$customer->getId())->getData();
            $response ["status"] = 'true';
            $response ["addressItem"] = $addressList;
            $response ["selected"] = end($addressList);
            return $resultJson->setData($response);
        } catch (LocalizedException $e) {
            $response['message'] = $e->getMessage();
            $resultJson->setHttpResponseCode(400);
            return $resultJson->setData($response);
        } catch (\Exception $e) {
            $response['message'] = __('Something went wrong');
            $resultJson->setHttpResponseCode(500);
            $this->logger->critical($e);
            return $resultJson->setData($response);
        }
    }
}

<?php
declare(strict_types=1);

namespace Sway\Customer\Model\Address;

use Exception;
use Magento\Customer\Api\Data\AddressInterfaceFactory;
use Magento\Customer\Model\ResourceModel\AddressRepository;
use Magento\Customer\Model\Session;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Quote\Api\CartRepositoryInterface;
use Sway\Api\Helper\Data as ApiHelper;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;
use Sway\Checkout\Helper\Data as CheckoutDataHelper;
use Sway\Checkout\Helper\Checkout as CheckoutHelper;
use Sway\Customer\Api\AddressManagementInterface;

class AddressManagement implements AddressManagementInterface
{
    const DEFAULT_COUNTRY_ID = 'VN';

    /**
     * @var AddressInterfaceFactory
     */
    protected $addressInterfaceFactory;

    /**
     * @var AddressRepository
     */
    protected $addressRepository;

    /**
     * @var Request
     */
    protected $request;

    /**
     * @var CheckoutDataHelper
     */
    protected $checkoutDataHelper;

    /**
     * @var ApiHelper
     */
    protected $apiHelper;

    /**
     * @var Session
     */
    protected $customerSession;

    /**
     * @var CartRepositoryInterface
     */
    protected $quoteRepository;

    /**
     * @var CheckoutHelper
     */
    protected $checkoutHelper;

    /**
     * @var MultiShippingInformationManagementInterface
     */
    protected $shippingInformationManagement;

    /**
     * @param AddressInterfaceFactory $addressInterfaceFactory
     * @param AddressRepository $addressRepository
     * @param Request $request
     * @param CheckoutDataHelper $checkoutDataHelper
     * @param ApiHelper $apiHelper
     * @param Session $customerSession
     * @param CartRepositoryInterface $quoteRepository
     * @param CheckoutHelper $checkoutHelper
     * @param MultiShippingInformationManagementInterface $shippingInformationManagement
     */
    public function __construct(
        AddressInterfaceFactory $addressInterfaceFactory,
        AddressRepository $addressRepository,
        Request $request,
        CheckoutDataHelper $checkoutDataHelper,
        ApiHelper $apiHelper,
        Session $customerSession,
        CartRepositoryInterface $quoteRepository,
        CheckoutHelper $checkoutHelper,
        MultiShippingInformationManagementInterface $shippingInformationManagement
    ) {
        $this->addressInterfaceFactory = $addressInterfaceFactory;
        $this->addressRepository = $addressRepository;
        $this->request = $request;
        $this->checkoutDataHelper = $checkoutDataHelper;
        $this->apiHelper = $apiHelper;
        $this->customerSession = $customerSession;
        $this->quoteRepository = $quoteRepository;
        $this->checkoutHelper = $checkoutHelper;
        $this->shippingInformationManagement = $shippingInformationManagement;
    }

    /**
     * {@inheritdoc}
     */
    public function addNewAddress($customerId)
    {
        try {
            $data = $this->request->getBodyParams();
            $this->validate($data);
            $address = $this->addressInterfaceFactory->create();
            $this->handleSaveCustomerData($data, $address, $customerId);

            return $this->apiHelper->responseSuccess([], __('Tạo mới dữ liệu địa chỉ của khách hàng thành công.'));
        } catch (LocalizedException $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @param $addressId
     * @return int|null
     */
    public function updateAddress($addressId)
    {
        try {
            $data = $this->request->getBodyParams();
            $this->validate($data);
            $address = $this->addressRepository->getById($addressId);
            if (!$address) {
                return $this->apiHelper->responseBadRequestError(__('Không có địa chỉ tồn tai.'));
            }

            $this->handleSaveCustomerData($data, $address, $address->getCustomerId());

            $quote = $this->quoteRepository->getActiveForCustomer($address->getCustomerId());
            if (!$quote || $quote->isVirtual() || 0 == $quote->getItemsCount()) {
                return $this->apiHelper->responseBadRequestError('quote là ảo hoặc quote không có sản phẩm bên trong.');
            }

            $listOrders = $this->checkoutHelper->getListOrdersInQuote($quote);
            if (count($listOrders) > 0) {
                foreach ($listOrders as $order) {
                    foreach ($order as $item) {
                        if ((string)$item['selected_shipping_address_id'] === $addressId) {
                            $quoteItem = $quote->getItemById($item['item_id']);
                            if ($quoteItem && $quoteItem->getData('selected_shipping_method') !== null) {
                                $quoteItem->setData('selected_shipping_method', null);
                                $quoteItem->setData('shipping_amount', 0);
                                $quoteItem->setData('shipping_fee', 0);
                                $quoteItem->save();
                            }
                        }
                    }
                }
            }

            return $this->apiHelper->responseSuccess([], __('Cập nhật dữ liệu địa chỉ của khách hàng thành công.'));
        } catch (LocalizedException|Exception $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @throws LocalizedException
     */
    private function handleSaveCustomerData($data, $address, $customerId)
    {
        $cityName = $this->checkoutDataHelper->getCityNameByCode($data['province_code'])->getName();
        $address->setCountryId($data['country_id'] ?? self::DEFAULT_COUNTRY_ID)
            ->setCustomerId($customerId)
            ->setCity($cityName ?? ' ')
            ->setFirstname($data['firstname'])
            ->setLastname($data['lastname'])
            ->setStreet($data['street'])
            ->setTelephone($data['telephone'])
            ->setCustomAttribute('province_code', $data['province_code'])
            ->setCustomAttribute('district_code', $data['district_code'])
            ->setCustomAttribute('ward_code', $data['ward_code']);

        if (isset($data['default_shipping'])) {
            $address->setIsDefaultShipping($data['default_shipping']);
        }

        if (isset($data['default_billing'])) {
            $address->setIsDefaultBilling($data['default_billing']);
        }

        $this->addressRepository->save($address);
    }

    /**
     * @param $postData
     * @return int|true|null
     */
    private function validate($postData)
    {
        $requireField = ['firstname', 'lastname', 'telephone', 'street', 'province_code', 'district_code', 'ward_code'];
        foreach ($requireField as $fieldName) {
            if (empty($postData[$fieldName])) {
                return $this->apiHelper->responseBadRequestError(__('Thiếu trường bắt buộc ' . $fieldName . '.'));
            }
        }

        return true;
    }
}


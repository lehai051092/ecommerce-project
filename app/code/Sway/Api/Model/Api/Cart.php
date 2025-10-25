<?php
declare(strict_types=1);

namespace Sway\Api\Model\Api;

use Magento\Catalog\Model\ProductFactory;
use Magento\Customer\Model\ResourceModel\CustomerRepository;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Webapi\Exception;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Model\Quote\ItemFactory;
use Magento\Quote\Model\QuoteFactory;
use Magento\Quote\Model\ResourceModel\Quote\Item;
use Magento\Store\Model\StoreManagerInterface;
use Sway\Api\Cart\CartInterface;
use Sway\Api\Helper\Data as ApiHelper;
use Sway\Checkout\Api\MultiShippingInformationManagementInterface;
use Sway\Checkout\Helper\Checkout as CheckoutHelper;
use Sway\Customer\Helper\Data as CustomerHelper;
use Sway\DoveExpressShipping\Helper\DoveExpressCheckPriceConfig;
use Sway\DoveExpressShipping\Model\Rest\Common\CustomerBasedPricingHandler;
use Sway\SplitOrder\Model\QuoteHandler;
use Webkul\Marketplace\Helper\Data as WkHelper;

class Cart implements CartInterface
{
    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var ResourceConnection
     */
    protected $resourceConnection;

    /**
     * @var Response
     */
    protected $response;

    /**
     * @var CustomerRepository
     */
    protected $customerRepository;

    /**
     * @var QuoteFactory
     */
    protected $quoteFactory;

    /**
     * @var Request
     */
    protected $request;

    /**
     * @var ProductFactory
     */
    protected $productFactory;

    /**
     * @var ItemFactory
     */
    protected $quoteItemFactory;

    /**
     * @var MultiShippingInformationManagementInterface
     */
    protected $informationShippingManagement;

    /**
     * @var WkHelper
     */
    protected $wkHelper;

    /**
     * @var CartRepositoryInterface
     */
    protected $quoteRepository;

    /**
     * @var CustomerBasedPricingHandler
     */
    protected $customerBasedPricingHandler;

    /**
     * @var DoveExpressCheckPriceConfig
     */
    protected $checkPriceConfig;

    /**
     * @var Item
     */
    protected $itemResourceModel;

    /**
     * @var ApiHelper
     */
    protected $apiHelper;

    /**
     * @var QuoteHandler
     */
    protected $quoteHandler;

    /**
     * @var CheckoutHelper
     */
    protected $checkoutHelper;

    /**
     * @var CustomerHelper
     */
    protected $customerHelper;
    protected \Magento\Quote\Api\CartItemRepositoryInterface $cartItemRepository;

    /**
     * @param StoreManagerInterface $storeManager
     * @param ResourceConnection $resourceConnection
     * @param Response $response
     * @param CustomerRepository $customerRepository
     * @param QuoteFactory $quoteFactory
     * @param Request $request
     * @param ProductFactory $productFactory
     * @param ItemFactory $quoteItemFactory
     * @param MultiShippingInformationManagementInterface $informationShippingManagement
     * @param WkHelper $wkHelper
     * @param CartRepositoryInterface $quoteRepository
     * @param CustomerBasedPricingHandler $customerBasedPricingHandler
     * @param DoveExpressCheckPriceConfig $checkPriceConfig
     * @param Item $itemResourceModel
     * @param ApiHelper $apiHelper
     * @param QuoteHandler $quoteHandler
     * @param CheckoutHelper $checkoutHelper
     * @param CustomerHelper $customerHelper
     */
    public function __construct(
        StoreManagerInterface $storeManager,
        ResourceConnection $resourceConnection,
        Response $response,
        CustomerRepository $customerRepository,
        QuoteFactory $quoteFactory,
        Request $request,
        ProductFactory $productFactory,
        ItemFactory $quoteItemFactory,
        MultiShippingInformationManagementInterface $informationShippingManagement,
        WkHelper $wkHelper,
        CartRepositoryInterface $quoteRepository,
        CustomerBasedPricingHandler $customerBasedPricingHandler,
        DoveExpressCheckPriceConfig $checkPriceConfig,
        Item $itemResourceModel,
        ApiHelper $apiHelper,
        QuoteHandler $quoteHandler,
        CheckoutHelper $checkoutHelper,
        CustomerHelper $customerHelper,
        \Magento\Quote\Api\CartItemRepositoryInterface $cartItemRepository
    ) {
        $this->storeManager = $storeManager;
        $this->resourceConnection = $resourceConnection;
        $this->response = $response;
        $this->customerRepository = $customerRepository;
        $this->quoteFactory = $quoteFactory;
        $this->request = $request;
        $this->productFactory = $productFactory;
        $this->quoteItemFactory = $quoteItemFactory;
        $this->informationShippingManagement = $informationShippingManagement;
        $this->wkHelper = $wkHelper;
        $this->quoteRepository = $quoteRepository;
        $this->customerBasedPricingHandler = $customerBasedPricingHandler;
        $this->checkPriceConfig = $checkPriceConfig;
        $this->itemResourceModel = $itemResourceModel;
        $this->apiHelper = $apiHelper;
        $this->quoteHandler = $quoteHandler;
        $this->checkoutHelper = $checkoutHelper;
        $this->customerHelper = $customerHelper;
        $this->cartItemRepository = $cartItemRepository;
    }

    /**
     * @param $customerId
     * @return int
     */
    public function getCartInformation($customerId)
    {
        try {
            $quote = $this->quoteRepository->getActiveForCustomer($customerId);
            if (!$quote || $quote->isVirtual() || 0 == $quote->getItemsCount()) {
                return $this->apiHelper->responseBadRequestError('quote là ảo hoặc quote không có sản phẩm bên trong.');
            }
            $quote->collectTotals();
            foreach ($quote->getAllItems() as $item) {
                $item->setQty((int)($item->getQty() ?? 0));
            }

            return $this->apiHelper->responseSuccess(
                [
                    'quote' => $quote->getData(),
                    'orders_in_quote' => $this->checkoutHelper->getListOrdersInQuote($quote)
                ],
                __('Lấy thông tin giỏ hàng thành công.')
            );
        } catch (NoSuchEntityException|LocalizedException $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @param $customerId
     * @return int
     */
    public function getShippingAddressesForQuoteItem($customerId)
    {
        try {
            $params = $this->request->getBodyParams();

            $quote_id = (isset($params['quote_id'])) ? $params['quote_id'] : null;
            $quote_item_id = (isset($params['quote_item_id'])) ? $params['quote_item_id'] : null;

            if (!$quote_id) {
                return $this->apiHelper->responseBadRequestError(__('Trường quote_id không tồn tại.'));
            }

            if (!$quote_item_id) {
                return $this->apiHelper->responseBadRequestError(__('Trường quote_item_id không tồn tại.'));
            }

            $quote = $this->quoteRepository->getActiveForCustomer($customerId);
            if (!$quote || $quote->isVirtual() || 0 == $quote->getItemsCount() || $quote_id != $quote->getId()) {
                return $this->apiHelper->responseBadRequestError('quote không tồn tai hoặc quote không có sản phẩm nào.');
            }

            $quoteItem = $quote->getItemById($quote_item_id);
            if (!$quoteItem || $quoteItem->getIsVirtual()) {
                return $this->apiHelper->responseBadRequestError('quoteItem không tồn tai.');
            }

            $allowedProvinceCodes = $this->checkoutHelper->getItemAllowedProvinceCodes($quoteItem);
            $allowedDistrictCodes = $this->checkoutHelper->getItemAllowedDistrictCodes($quoteItem);
            $addressesCollection = $this->customerHelper->getAddressesByCustomerId($customerId);

            if ($allowedProvinceCodes) {
                $addressesCollection->addAttributeToFilter('province_code', ['in' => $allowedProvinceCodes]);
            }

            if ($allowedDistrictCodes) {
                $addressesCollection->addAttributeToFilter('district_code', ['in' => $allowedDistrictCodes]);
            }

            $shippingAddresses = [];
            /** @var \Magento\Customer\Model\Address $address */
            foreach ($addressesCollection as $address) {
                $shippingAddresses[] = $address->getData();
            }

            foreach ($shippingAddresses as $index => $address) {
                unset($shippingAddresses[$index]['attributes']);
            }

            return $this->apiHelper->responseSuccess(
                [
                    'shipping_addresses' => $shippingAddresses
                ],
                __('Lấy thông tin địa chỉ giao hàng của sản phẩm thành công.')
            );
        } catch (NoSuchEntityException|LocalizedException $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @param $customerId
     * @return int|null
     */
    public function getShippingMethodsForQuoteItem($customerId)
    {
        try {
            $params = $this->request->getBodyParams();
            $quote_id = (isset($params['quote_id'])) ? $params['quote_id'] : null;
            $quote_item_id = (isset($params['quote_item_id'])) ? $params['quote_item_id'] : null;
            $address_id = (isset($params['address_id'])) ? $params['address_id'] : null;
            $seller_id = (isset($params['seller_id'])) ? $params['seller_id'] : null;

            if (!$quote_id) {
                return $this->apiHelper->responseBadRequestError(__('Trường quote_id không tồn tại.'));
            }

            if (!$quote_item_id) {
                return $this->apiHelper->responseBadRequestError(__('Trường quote_item_id không tồn tại.'));
            }

            if (!$address_id) {
                return $this->apiHelper->responseBadRequestError(__('Trường address_id không tồn tại.'));
            }

            if (!$seller_id) {
                return $this->apiHelper->responseBadRequestError(__('Trường seller_id không tồn tại.'));
            }

            $quote = $this->quoteRepository->getActiveForCustomer($customerId);
            if (!$quote && $quote->isVirtual() || 0 == $quote->getItemsCount() || $quote_id != $quote->getId()) {
                return $this->apiHelper->responseBadRequestError('quote không tồn tai hoặc quote không có sản phẩm nào.');
            }

            $quoteItem = $quote->getItemById($quote_item_id);
            if (!$quoteItem || $quoteItem->getIsVirtual()) {
                return $this->apiHelper->responseBadRequestError('quoteItem không tồn tai.');
            }

            $listShippingMethods = [];
            $listOrders = $this->checkoutHelper->getListOrdersInQuote($quote);
            foreach ($listOrders as $order) {
                foreach ($order as $item) {
                    if ($quoteItem->getItemId() == $item['item_id']) {
                       $listShippingMethods = $this->checkoutHelper->getListShippingMethods($quoteItem, $this->checkPriceConfig->getShippingMethodsDefault($quote));
                    }
                }
            }

            return $this->apiHelper->responseSuccess(
                [
                    'shippingMethods' => $listShippingMethods,
                ],
                'Lấy thông tin phương thức vận chuyển của sản phẩm thành công.'
            );
        } catch (NoSuchEntityException|LocalizedException $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @inheritdoc
     */
    public function addToCart($customerId)
    {
        try {
            $params = $this->request->getBodyParams();
            $qty = $params['quantity'] ?? null;
            if ($qty === null) {
                return $this->apiHelper->responseBadRequestError(__('Trường quantity không tồn tại.'));
            }
            if ($qty > 5) {
                return $this->apiHelper->responseBadRequestError(__('Không được mua quá 5 sản phẩm.'));
            }

            $productId = $params['product_id'] ?? null;
            if ($productId === null) {
                return $this->apiHelper->responseBadRequestError(__('Trường product_id không tồn tại.'));
            }

            $addressId = $params['address_id'] ?? null;
            if ($addressId === null) {
                return $this->apiHelper->responseBadRequestError(__('Trường address_id không tồn tại.'));
            }

            $product = $this->productFactory->create()->load($productId);
            if (!$product->getId()) {
                return $this->apiHelper->responseBadRequestError(__('Sản phẩm không tồn tại.'));
            }

            $options = [];
            $customWeight = 0;
            if ($product->getData('has_options') && $product->getData('required_options')) {
                $customOptionId = $params['custom_option_id'] ?? null;
                if ($customOptionId === null) {
                    return $this->apiHelper->responseBadRequestError(__('Trường custom_option_id không tồn tại.'));
                }

                foreach ($product->getOptions() as $o) {
                    foreach ($o->getValues() as $value) {
                        if ($value->getData('option_type_id') == $customOptionId) {
                            $options[$value->getData('option_id')] = $value->getData('option_type_id');
                            $customWeight = $value->getData('custom_weight');
                        }
                    }
                }
            }

            $store = $this->storeManager->getStore();
            $currency = $store->getCurrentCurrency();
            $customer = $this->customerRepository->getById($customerId);
            $quote = $this->quoteFactory->create()->loadByCustomer($customerId);
            if (count($quote->getData()) === 0) {
                $quote->setStore($store);
                $quote->assignCustomer($customer);
                $quote->setBaseCurrencyCode($currency['currency_code']);
                $quote->setQuoteCurrencyCode($currency['currency_code']);
                $quote->setStoreCurrencyCode($currency['currency_code']);
            }

            $request = new DataObject([
                'product_id' => $productId,
                'address_id' => $addressId,
                'qty' => $qty,
                'options' => $options
            ]);
            $quote->addProduct($product, $request);
            $quote->collectTotals();
            $quote->save();

            $quoteArray = $quote->toArray();
            $quoteItemId = [];
            foreach ($quote->getAllVisibleItems() as $item) {
                $quoteArray['items'][] = $item->getData();
                if ($item->getProductId() == $productId) {
                    $quoteItemId = $item->getId();
                }
            }
            $currentItemQuote = $quote->getItemById($quoteItemId);
            if ($product->getData('has_options') && $product->getData('required_options')) {
                $currentItemQuote->setData('selected_custom_option_id', json_encode($options));
                $currentItemQuote->setData('custom_weight', $customWeight);
            }
            $this->informationShippingManagement->saveQuoteItemAddressByAddressId($quote, $quoteItemId, $addressId);

            return $this->apiHelper->responseSuccess(
                [
                    'quote' => $quoteArray
                ],
                __('Thêm sản phẩm vào giỏ hàng thành công.'));
        } catch (\Exception $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @inheritdoc
     */
    public function updateOptionItem($customerId)
    {
        try {
            $params = $this->request->getBodyParams();
            $quoteItemId = $params['quote_item_id'] ?? null;
            if ($quoteItemId === null) {
                return $this->apiHelper->responseBadRequestError(__('Trường quote_item_id không tồn tại.'));
            }

            $options = $params['options'] ?? null;
            if ($options === null) {
                return $this->apiHelper->responseBadRequestError(__('Trường options không tồn tại.'));
            }

            $qty = $params['qty'] ?? null;
            if ($qty === null) {
                return $this->apiHelper->responseBadRequestError(__('Trường qty không tồn tại.'));
            }

            $quote = $this->quoteRepository->getActiveForCustomer($customerId);
            if (!$quote || $quote->isVirtual() || 0 == $quote->getItemsCount()) {
                return $this->apiHelper->responseBadRequestError('quote là ảo hoặc quote không có sản phẩm bên trong.');
            }

            $quoteItem = $quote->getItemById($quoteItemId);
            if (!$quoteItem || $quoteItem->getIsVirtual()) {
                return $this->apiHelper->responseBadRequestError('quoteItem không tồn tại.');
            }

            $params = $this->apiHelper->prepareOptions($params, $quoteItemId);
            $item = $quote->updateItem($quoteItemId, new DataObject($params));
            if (is_string($item)) {
                throw new LocalizedException(__($item));
            }
            if ($item->getHasError()) {
                throw new LocalizedException(__($item->getMessage()));
            }

            foreach ($options as $key => $option) {
                $customOptionId = $option;
            }
            $product = $item->getProduct();
            if ($product->getData('has_options') && $product->getData('required_options') && $customOptionId > 0) {
                foreach ($product->getOptions() as $o) {
                    foreach ($o->getValues() as $value) {
                        if ($value->getData('option_type_id') == $customOptionId) {
                            $customWeight = $value->getData('custom_weight');
                        }
                    }
                }
            }
            $item->setData('selected_custom_option_id', json_encode($options));
            $item->setData('custom_weight', $customWeight);
            $this->quoteRepository->save($quote);

            return $this->apiHelper->responseSuccess([], __('Cập nhật option sản phẩm trong giỏ hàng thành công.'));
        } catch (NoSuchEntityException|LocalizedException $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @inheritdoc
     */
    public function changeQuantityCartItemByCustomer($customerId)
    {
        $params = $this->request->getBodyParams();
        $quote = $this->quoteFactory->create()->load($params['quote_id']);
        $item = $quote->getItemById($params['item_id']);
        $customerQuote = $this->quoteFactory->create()->loadByCustomer($customerId);

        if ($quote->getId() != $customerQuote->getId()) {
            $data = [
                'status' => Exception::HTTP_NOT_FOUND,
                'message' => 'Customer and Cart not match'
            ];

            return $this->response->setHeader('Content-Type', 'application/json', true)
                ->setBody(json_encode($data))
                ->sendResponse();
        }

        if ($item->getQuoteId() != $quote->getId()) {
            $data = [
                'status' => Exception::HTTP_NOT_FOUND,
                'message' => 'Cart item not found in Cart'
            ];

            return $this->response->setHeader('Content-Type', 'application/json', true)
                ->setBody(json_encode($data))
                ->sendResponse();
        }
        if (!array_key_exists('quantity',$params)) {
            $data = [
                'status' => Exception::HTTP_NOT_FOUND,
                'message' => 'Field "quantity" is required'
            ];

            return $this->response->setHeader('Content-Type', 'application/json', true)
                ->setBody(json_encode($data))
                ->sendResponse();
        }
        $cartItems = $this->cartItemRepository->getList($params['quote_id']);

        foreach ($cartItems as $cartItem) {
            if ($cartItem->getItemId() == $params['item_id']) {
                $cartItem->setQty($params['quantity']);
                $quoteItems = $quote->getItems();
                $quoteItems[] = $cartItem;
                $quote->setItems($quoteItems);
                $this->quoteRepository->save($quote);
                $quote->collectTotals();
            }
        }

        $result = $quote->toArray();
        foreach ($quote->getAllVisibleItems() as $item) {
            $result['items'][] = $item->getData();
        }

        $data = [
            'status' => ResponseConstraint::HTTP_OK,
            'data' => $result
        ];

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @inheritdoc
     */
    public function deleteCartItemByCustomer($customerId)
    {
        $params = $this->request->getBodyParams();
        $quote = $this->quoteFactory->create()->load($params['quote_id']);
        $item = $quote->getItemById($params['item_id']);
        if(!$item) {
            $data = [
                'status' => Exception::HTTP_NOT_FOUND,
                'message' => "Item not found in Cart, please try again."
            ];

            return $this->response->setHeader('Content-Type', 'application/json', true)
                ->setBody(json_encode($data))
                ->sendResponse();
        }
        $quote->deleteItem($item)->collectTotals()->save();

        $result = $quote->toArray();
        if (count($quote->getAllVisibleItems()) == 0 ) {
            $quote->delete();
        } else {
            foreach ($quote->getAllVisibleItems() as $item) {
                $result['items'][] = $item->getData();
            }
        }


        $data = [
            'status' => ResponseConstraint::HTTP_OK,
            'data' => $result
        ];

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * @param $customerId
     * @return int
     */
    public function getCouponsListByQuoteId($customerId)
    {
        try {
            $quote = $this->quoteRepository->getActiveForCustomer($customerId);
            if (!$quote || $quote->isVirtual() || 0 == $quote->getItemsCount()) {
                return $this->apiHelper->responseBadRequestError('quote là ảo hoặc quote không có sản phẩm bên trong.');
            }

            $address = $quote->getShippingAddress();
            $rules = $this->checkoutHelper->getRulesCollection($customerId);
            $ruleArray = [];

            $items = $quote->getAllVisibleItems();

            foreach ($rules as $rule) {
                $validate = $this->checkoutHelper->canProcessRule($rule, $address);
                $validAction = false;

                foreach ($items as $item) {
                    if ($validAction = $rule->getActions()->validate($item)) {
                        break;
                    }
                }

                if ($validate && $validAction) {
                    $ruleArray[] = [
                        'name' => $rule->getName(),
                        'description' => $rule->getDescription(),
                        'coupon' => $rule->getCode(),
                        'from_date' => $rule->getFromDate(),
                        'to_date' => $rule->getToDate()
                    ];
                }
            }

            return $this->apiHelper->responseSuccess(
                [
                    'couponsList' => $ruleArray
                ],
                __('Lấy danh sách phiếu giảm giá cho giỏ hàng thành công.')
            );
        } catch (NoSuchEntityException $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }
}

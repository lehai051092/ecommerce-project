<?php

namespace Sway\Customer\Model;

use Exception;
use Magento\Catalog\Model\Product as ProductCollection;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\ProductRepository;
use Magento\CatalogInventory\Api\StockStateInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Api\Data\CustomerInterface;
use Magento\Framework\Api\Data\ImageContentInterface;
use Magento\Framework\Api\ImageContentValidator;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\File\Uploader;
use Magento\Framework\Filesystem;
use Magento\Framework\UrlInterface;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Wishlist\Model\ResourceModel\Item\CollectionFactory as WishlistCollectionFactory;
use Sway\Api\Helper\Data as ApiHelper;
use Sway\Customer\Api\CustomerManagementInterface;

/**
 * Class Sway\Customer\Model\CustomerManagement
 */
class CustomerManagement implements CustomerManagementInterface
{
    /**
     * @var WishlistCollectionFactory
     */
    protected $_wishlistCollectionFactory;

    /**
     * @var ProductRepository
     */
    protected $_productRepository;

    /**
     * @var Response
     */
    protected $response;

    /**
     * @var ImageContentValidator
     */
    private $imageContentValidator;

    /**
     * @var Filesystem
     */
    private $filesystem;

    /**
     * @var CustomerRepositoryInterface
     */
    private $customerRepository;

    private $productCollection;

    private $stockState;

    private $option;

    private $storeManager;

    private $apiHelper;

    /**
     * CustomerManagement constructor.
     * @param CustomerRepositoryInterface $customerRepository
     * @param WishlistCollectionFactory $wishlistCollectionFactory
     * @param ProductRepository $productRepository
     * @param ImageContentValidator $imageContentValidator
     * @param Filesystem $filesystem
     * @param ProductCollection $productCollection
     * @param Option $option
     * @param StockStateInterface $stockState
     * @param Response $response
     * @param StoreManagerInterface $storeManager
     * @param ApiHelper $apiHelper
     */
    public function __construct(
        CustomerRepositoryInterface $customerRepository,
        WishlistCollectionFactory $wishlistCollectionFactory,
        ProductRepository $productRepository,
        ImageContentValidator $imageContentValidator,
        Filesystem $filesystem,
        ProductCollection $productCollection,
        Option $option,
        StockStateInterface $stockState,
        Response $response,
        StoreManagerInterface $storeManager,
        ApiHelper $apiHelper
    ) {
        $this->customerRepository = $customerRepository;
        $this->_wishlistCollectionFactory = $wishlistCollectionFactory;
        $this->_productRepository = $productRepository;
        $this->imageContentValidator = $imageContentValidator;
        $this->filesystem = $filesystem;
        $this->productCollection = $productCollection;
        $this->option = $option;
        $this->stockState = $stockState;
        $this->response = $response;
        $this->storeManager = $storeManager;
        $this->apiHelper = $apiHelper;
    }

    /**
     * {@inheritdoc}
     */
    public function getWishList($customerId)
    {
        $wishlist = $this->_wishlistCollectionFactory->create()
            ->addCustomerIdFilter($customerId);

        // TODO: Pagination and additinal product info if needed
        $products = [];

        foreach ($wishlist as $product) {
            $productInfo = $this->_productRepository->getById($product->getProductId());
            $products[] = $productInfo->getData();
        }

        return $products = $this->getCustomOptions($products);
    }

    /**
     * @param ImageContentInterface $image
     * @param $customerId
     * @return int|null
     */
    public function saveProfilePicture(ImageContentInterface $image, $customerId)
    {
        try {
            $customer = $this->customerRepository->getById($customerId);
            $imgData = $image->getBase64EncodedData();
            $imgData = str_replace(' ', '+', $imgData);
            $imgData = substr($imgData, strpos($imgData, ",") + 1);
            $image->setBase64EncodedData($imgData);
            $decodedImage = base64_decode($imgData);
            $imageProperties = getimagesizefromstring($decodedImage);
            if (!$imageProperties) {
                return $this->apiHelper->responseBadRequestError('Không thể lấy thuộc tính từ hình ảnh.');
            }

            if ($this->imageContentValidator->isValid($image)) {
                $mediaDirWrite = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
                $directory = $mediaDirWrite->getAbsolutePath('customer/customer_sway/images');
                $fileName = $image->getName();
                $ext = pathinfo($fileName, PATHINFO_EXTENSION);
                if (!in_array(strtolower($ext), ['jpg', 'jpeg', 'svg', 'png'])) {
                    return $this->apiHelper->responseBadRequestError('Loại tệp không được phép.');
                }
                $fileName = $customerId . '.' . $ext;
                $image->setName($fileName);
                $path = Uploader::getDispersionPath($image->getName());
                $mediaDirWrite->create($directory . $path);
                $imagePath = $path . '/' . $image->getName();
                $fileAbsolutePath = $directory . $imagePath;
                $mediaDirWrite->getDriver()->filePutContents($fileAbsolutePath, $decodedImage);
                $customer->setCustomAttribute('sway_customer_profile_picture', '/customer_sway/images' . $imagePath);
                $this->customerRepository->save($customer);
            }

            if ($customer->getCustomAttribute('sway_customer_profile_picture')->getValue()) {
                $customer->setCustomAttribute('sway_customer_profile_picture', $this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA) . 'customer' . $customer->getCustomAttribute('sway_customer_profile_picture')->getValue());
            }

            return $this->apiHelper->responseSuccess(
                [
                    'customer_profile_picture' => $customer->getCustomAttribute('sway_customer_profile_picture')->getValue(),
                ],
                __('Lưu ảnh thành công!')
            );
        } catch (NoSuchEntityException|LocalizedException $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    /**
     * @param $customerId
     * @return int|null
     */
    public function removeProfilePicture($customerId)
    {
        try {
            $customer = $this->customerRepository->getById($customerId);
            $mediaDirWrite = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
            $filePath = $customer->getCustomAttribute('sway_customer_profile_picture') ?
                $customer->getCustomAttribute('sway_customer_profile_picture')->getValue() : false;
            if (!$filePath) {
                return $this->apiHelper->responseBadRequestError('Không tìm thấy ảnh.');
            }
            $fileFullPath = $mediaDirWrite->getAbsolutePath($filePath);
            if ($mediaDirWrite->getDriver()->isFile($fileFullPath)) {
                $mediaDirWrite->getDriver()->deleteFile($fileFullPath);
            }
            $customer->setCustomAttribute('sway_customer_profile_picture', null);
            $this->customerRepository->save($customer);
            return $this->apiHelper->responseSuccess([], __('Xoá ảnh thành công!'));
        } catch (NoSuchEntityException|LocalizedException $e) {
            return $this->apiHelper->responseServerError($e->getMessage());
        }
    }

    private function getCustomOptions($products)
    {
        foreach ($products as $key => $product) {
            $valueData = [];
            $values = [];
            $productCollection = $this->productCollection->load($product['entity_id']);
            $price = $productCollection->getSpecialPrice() ?: $productCollection->getPrice();
            $product['product_sell'] = ($productCollection->getNumberSell() > 100) ? $productCollection->getNumberSell(): 100;
            $product['quantity'] = $this->stockState->getStockQty($product['entity_id']);
            $product['sale_off'] = 0;
            $product['price'] = (float)$product['price'];
            $product['special_price'] = isset($product['special_price']) && $product['special_price'] ? (float)$product['special_price'] : 0;
            if($productCollection->getSpecialPrice()){
                $product['sale_off'] = 100 - ($productCollection->getSpecialPrice() / $productCollection->getPrice() * 100);
            }
            $customOptions = $this->option->getProductOptionCollection($productCollection);
            foreach ($customOptions as $option) {
                $values = $option->getValues();
                if (empty($values)) { //check if option has values (Option can have values only if option type is checkbox, radio, multiselect or drop-down)
                    continue;
                }

                if (isset($values) && count($values)) {
                    foreach ($values as $value) {
                        $data = $value->getData();
                        if ($data['price_type'] == 'fixed') {
                            $data['total_price'] = $price + $data['price'];
                        } elseif ($data['price_type'] == 'percent') {
                            $data['total_price'] = $price + ($price * $data['price'] / 100);
                        }

                        $valueData[$option['default_title']][] = $data; //do whatever you want will value data
                    }
                }
            }
            if (isset($valueData) && count($valueData)) {
                $product['custom_options'] = $valueData;
            }

            $products[$key] = $product;
        }

        return $products;
    }
}

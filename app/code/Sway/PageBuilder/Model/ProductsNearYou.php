<?php
declare(strict_types=1);

namespace Sway\PageBuilder\Model;

use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\DataObject;
use Magento\Framework\App\Http\Context as HttpContext;
use Magento\Framework\HTTP\PhpEnvironment\RemoteAddress;
use Sway\DoveExpressShipping\Helper\DoveExpressConfig;
use Sway\PageBuilder\Model\ResourceModel\IPV4\CollectionFactory as IPV4CollectionFactory;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\CollectionFactory as VietnamLocationCollectionFactory;

class ProductsNearYou
{
    /**
     * @var HttpContext
     */
    private HttpContext $httpContext;

    /**
     * @var RemoteAddress
     */
    private RemoteAddress $remoteAddress;

    /**
     * @var ProductCollectionFactory
     */
    private ProductCollectionFactory $productCollectionFactory;

    /**
     * @var IPV4CollectionFactory
     */
    private IPV4CollectionFactory $IPV4CollectionFactory;

    /**
     * @var VietnamLocationCollectionFactory
     */
    private VietnamLocationCollectionFactory $vietnamLocationCollectionFactory;

    /**
     * @var DoveExpressConfig
     */
    private DoveExpressConfig $doveExpressConfig;

    /**
     * PromotionProducts constructor.
     * @param HttpContext $httpContext
     * @param RemoteAddress $remoteAddress
     * @param ProductCollectionFactory $productCollectionFactory
     * @param IPV4CollectionFactory $IPV4CollectionFactory
     * @param VietnamLocationCollectionFactory $vietnamLocationCollectionFactory
     * @param DoveExpressConfig $doveExpressConfig
     */
    public function __construct(
        HttpContext $httpContext,
        RemoteAddress $remoteAddress,
        ProductCollectionFactory $productCollectionFactory,
        IPV4CollectionFactory $IPV4CollectionFactory,
        VietnamLocationCollectionFactory $vietnamLocationCollectionFactory,
        DoveExpressConfig $doveExpressConfig
    ) {
        $this->httpContext = $httpContext;
        $this->remoteAddress = $remoteAddress;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->IPV4CollectionFactory = $IPV4CollectionFactory;
        $this->vietnamLocationCollectionFactory = $vietnamLocationCollectionFactory;
        $this->doveExpressConfig = $doveExpressConfig;
    }

    /**
     * @param $storeId
     * @param $productCount
     * @return Collection
     */
    public function getProductsNearYou($storeId, $productCount)
    {
        $resultIds = [];
        $ipAddress = $this->getCustomerIpAddress();
        $range = $this->convertIpAddress($ipAddress);
        $ipv4 = $this->getIPV4StringWithRange($range);
        if ($ipv4) {
            $stateName = $ipv4->getData('state_name');
            if ($stateName) {
                $stateNameSlug = $this->doveExpressConfig->createSlug($stateName);
                $vietnamLocation = $this->getVietnamLocationLikeCodename($stateNameSlug);
                $vietnamLocationId = $vietnamLocation->getData('vietnamlocation_id');
                $productCollection = $this->productCollectionFactory->create()
                    ->addFieldToSelect('*')
                    ->addFieldToFilter('sway_vietnam_location', ['like' => "%$vietnamLocationId%"]);
                if (count($productCollection->getData()) > 0) {
                    foreach ($productCollection->getData() as $product) {
                        $locationArr = explode(',', $product['sway_vietnam_location']);
                        if (in_array($vietnamLocationId, $locationArr)) {
                            array_push($resultIds, $product['entity_id']);
                        }
                    }
                }
            }
        }

        $collection = $this->productCollectionFactory->create();
        $collection->addAttributeToSelect('*');
        $productIds = (count($resultIds) > 0) ? $resultIds : $collection->getAllIds();
        shuffle($productIds);
        $randomProductIds = array_slice($productIds, 0, $productCount);
        return $this->productCollectionFactory->create()
            ->addAttributeToSelect('*')
            ->setStoreId($storeId)
            ->addIdFilter($randomProductIds)
            ->setPageSize($productCount);
    }

    /**
     * Get customer's IPv4 address
     *
     * @return string
     */
    private function getCustomerIpAddress()
    {
        // Get customer's IP address using HttpContext
        $ipAddress = $this->httpContext->getValue('remote_addr');

        // If the HttpContext does not provide the IP, use RemoteAddress as a fallback
        if (!$ipAddress) {
            $ipAddress = $this->remoteAddress->getRemoteAddress();
        }

        // Ensure that the IP address is in IPv4 format
        $ipAddress = filter_var($ipAddress, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4);

        return $ipAddress ?: ''; // Return the IPv4 address or an empty string if it's not valid
    }

    /**
     * @param $ipAddress
     * @return int
     */
    private function convertIpAddress($ipAddress)
    {
        $ipAsNumber = ip2long($ipAddress);
        return ($ipAsNumber === false) ? null : $ipAsNumber;
    }

    /**
     * @param $range
     * @return DataObject
     */
    private function getIPV4StringWithRange($range)
    {
        return $this->IPV4CollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('start_range', ['lteq' => $range])
            ->addFieldToFilter('end_range', ['gteq' => $range])
            ->getFirstItem();
    }

    /**
     * @param $codename
     * @return DataObject
     */
    private function getVietnamLocationLikeCodename($codename)
    {
        return $this->vietnamLocationCollectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('codename', ['like' => "%$codename%"])
            ->addFieldToFilter('type', 'province')
            ->getFirstItem();
    }
}

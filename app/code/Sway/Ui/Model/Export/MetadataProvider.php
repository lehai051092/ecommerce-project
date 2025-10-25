<?php
declare(strict_types=1);

namespace Sway\Ui\Model\Export;

use Magento\Framework\Api\Search\DocumentInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Locale\ResolverInterface;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;
use Magento\Framework\View\Element\UiComponentInterface;
use Magento\Ui\Component\MassAction\Filter;
use Sway\Marketplace\Helper\Data;
use Sway\DoveExpressShipping\Model\ResourceModel\PickupLocation\CollectionFactory;

class MetadataProvider extends \Magento\Ui\Model\Export\MetadataProvider
{
    /**
     * @var Data
     */
    protected $helper;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @param Filter $filter
     * @param TimezoneInterface $localeDate
     * @param ResolverInterface $localeResolver
     * @param Data $helper
     * @param CollectionFactory $collectionFactory
     * @param string $dateFormat
     * @param array $data
     */
    public function __construct(
        Filter            $filter,
        TimezoneInterface $localeDate,
        ResolverInterface $localeResolver,
        Data              $helper,
        CollectionFactory $collectionFactory,
        string            $dateFormat = 'M j, Y h:i:s A',
        array             $data = []
    ) {
        parent::__construct(
            $filter,
            $localeDate,
            $localeResolver,
            $dateFormat,
            $data
        );
        $this->helper = $helper;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Retrieve Headers row array for Export
     *
     * @param UiComponentInterface $component
     *
     * @return string[]
     * @throws \Exception
     */
    public function getHeaders(UiComponentInterface $component): array
    {
        $row = [];
        foreach ($this->getColumns($component) as $column) {
            $row[] = $column->getData('config/label');
        }

        if ($component->getName() === 'marketplace_sellers_list') {
            $row[] = 'Seller Address';
        }

        return $row;
    }

    /**
     * Returns DB fields list
     *
     * @param UiComponentInterface $component
     *
     * @return string[]
     * @throws \Exception
     */
    public function getFields(UiComponentInterface $component): array
    {
        $row = [];
        foreach ($this->getColumns($component) as $column) {
            $row[] = $column->getName();
        }

        if ($component->getName() === 'marketplace_sellers_list') {
            $row[] = 'seller_address';
        }

        return $row;
    }

    /**
     * Returns row data
     *
     * @param DocumentInterface $document
     * @param array $fields
     * @param array $options
     *
     * @return string[]
     */
    public function getRowData(DocumentInterface $document, $fields, $options): array
    {
        $row = [];
        foreach ($fields as $column) {
            if (isset($options[$column])) {
                $key = $document->getCustomAttribute($column)->getValue();
                if (isset($options[$column][$key])) {
                    $row[] = $options[$column][$key];
                } else {
                    $row[] = $key;
                }
            } else {
                if ($column === 'seller_address') {
                    $seller = $this->helper->getSellerDataBySellerId($document->getCustomAttribute('seller_id')->getValue())->getLastItem();
                    $storePickup = $seller->getData('store_pickup') ?: '';
                    $companyLocality = $seller->getData('company_locality') ?: '';

                    if (isset($storePickup)) {
                        $city = $this->getStorePickupLocationByLocationId($storePickup);
                        $cityName = '';
                        $provinceName = '';
                        if ($city) {
                            $cityName = ' ' . $city->getData('name');
                            $province = $this->getStorePickupLocationByLocationId($city->getData('parent_id'));
                            if ($province) {
                                $provinceName = ' ' . $province->getData('name');
                            }
                        }

                        $row[] = $companyLocality . $cityName . $provinceName;
                    }
                } else if (in_array($column, ['base_grand_total', 'grand_total', 'subtotal', 'total_refunded', 'subtotal', 'shipping_and_handling'])) {
                    $value = $document->getCustomAttribute($column)->getValue();
                    $valueFormat = number_format((float)$value, 0, '', '');
                    $row[] = $valueFormat;
                } else {
                    $row[] = $document->getCustomAttribute($column)->getValue();
                }
            }
        }

        return $row;
    }

    /**
     * @param $locationId
     * @return DataObject
     */
    private function getStorePickupLocationByLocationId($locationId)
    {
        return $this->collectionFactory->create()
            ->addFieldToSelect('*')
            ->addFieldToFilter('pickup_location_id', $locationId)
            ->getFirstItem();
    }
}

<?php
declare(strict_types=1);

namespace Sway\VietnamLocation\Ui\DataProvider\Product\Form\Modifier;

use Magento\Backend\Model\Auth\Session;
use Magento\Catalog\Model\Locator\LocatorInterface;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\AbstractModifier;
use Magento\Framework\App\CacheInterface;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\DB\Helper as DbHelper;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\Stdlib\ArrayManager;
use Magento\Framework\UrlInterface;
use Sway\VietnamLocation\Model\ResourceModel\VietnamLocation\Collection;

class Location extends AbstractModifier
{
    /**
     * Id of location tree root
     */
    public const TREE_ROOT_ID = 1;
    public const CACHE_TAG = 'loc_c';

    /**#@+
     * Location tree cache id
     */
    public const SWAY_VIETNAM_LOCATION_TREE_ID = 'CATALOG_PRODUCT_SWAY_VIETNAM_LOCATION_TREE';
    /**#@-*/

    /**
     * @var DbHelper
     * @since 101.0.0
     */
    protected $dbHelper;

    /**
     * @var array
     * @deprecated 101.0.0
     * @since 101.0.0
     */
    protected $locationTrees = [];

    /**
     * @var LocatorInterface
     * @since 101.0.0
     */
    protected $locator;

    /**
     * @var UrlInterface
     * @since 101.0.0
     */
    protected $urlBuilder;

    /**
     * @var ArrayManager
     * @since 101.0.0
     */
    protected $arrayManager;

    /**
     * @var CacheInterface
     */
    private $cacheManager;

    /**
     * @var SerializerInterface
     */
    private $serializer;

    /**
     * @var Session
     */
    private $session;

    /**
     * @var Collection
     */
    private $locationCollection;

    /**
     * @param LocatorInterface $locator
     * @param DbHelper $dbHelper
     * @param UrlInterface $urlBuilder
     * @param ArrayManager $arrayManager
     * @param Collection $locationCollection
     * @param SerializerInterface|null $serializer
     * @param Session|null $session
     */
    public function __construct(
        LocatorInterface $locator,
        DbHelper $dbHelper,
        UrlInterface $urlBuilder,
        ArrayManager $arrayManager,
        Collection $locationCollection,
        SerializerInterface $serializer = null,
        Session $session = null
    ) {
        $this->locator = $locator;
        $this->dbHelper = $dbHelper;
        $this->urlBuilder = $urlBuilder;
        $this->arrayManager = $arrayManager;
        $this->locationCollection = $locationCollection;
        $this->serializer = $serializer ?: ObjectManager::getInstance()->get(SerializerInterface::class);
        $this->session = $session ?: ObjectManager::getInstance()->get(Session::class);
    }

    /**
     * Retrieve cache interface
     *
     * @return CacheInterface
     * @deprecated 101.0.3
     */
    private function getCacheManager(): CacheInterface
    {
        if (!$this->cacheManager) {
            $this->cacheManager = ObjectManager::getInstance()
                ->get(CacheInterface::class);
        }
        return $this->cacheManager;
    }

    /**
     * @inheritdoc
     * @since 101.0.0
     */
    public function modifyMeta(array $meta)
    {
        $meta = $this->customizeLocationField($meta);
        return $meta;
    }

    /**
     * @inheritdoc
     * @since 101.0.0
     */
    public function modifyData(array $data)
    {
        return $data;
    }

    /**
     * Customize sway location field
     *
     * @param array $meta
     * @return array
     * @throws LocalizedException
     * @since 101.0.0
     */
    protected function customizeLocationField(array $meta)
    {
        $fieldCode = 'sway_vietnam_location';
        $elementPath = $this->arrayManager->findPath($fieldCode, $meta, null, 'children');
        $containerPath = $this->arrayManager->findPath(static::CONTAINER_PREFIX . $fieldCode, $meta, null, 'children');
        $fieldIsDisabled = $this->locator->getProduct()->isLockedAttribute($fieldCode);

        if (!$elementPath) {
            return $meta;
        }

        $value = [
            'arguments' => [
                'data' => [
                    'config' => [
                        'label' => false,
                        'required' => false,
                        'dataScope' => '',
                        'breakLine' => false,
                        'formElement' => 'container',
                        'componentType' => 'container',
                        'component' => 'Magento_Ui/js/form/components/group',
                        'disabled' => $this->locator->getProduct()->isLockedAttribute($fieldCode),
                    ],
                ],
            ],
            'children' => [
                $fieldCode => [
                    'arguments' => [
                        'data' => [
                            'config' => [
                                'formElement' => 'select',
                                'componentType' => 'field',
                                'component' => 'Magento_Catalog/js/components/new-category',
                                'filterOptions' => true,
                                'chipsEnabled' => true,
                                'disableLabel' => true,
                                'levelsVisibility' => '1',
                                'disabled' => $fieldIsDisabled,
                                'elementTmpl' => 'ui/grid/filters/elements/ui-select',
                                'options' => $this->getLocationTree(),
                                'listens' => [
                                    'index=create_category:responseData' => 'setParsed',
                                    'newOption' => 'toggleOptionSelected'
                                ],
                                'config' => [
                                    'dataScope' => $fieldCode,
                                    'sortOrder' => 10,
                                ],
                            ],
                        ],
                    ],
                ],
            ]
        ];
        $meta = $this->arrayManager->merge($containerPath, $meta, $value);

        return $meta;
    }

    /**
     * Retrieve location tree
     *
     * @param string|null $filter
     * @return array
     * @throws LocalizedException
     * @since 101.0.0
     */
    protected function getLocationTree($filter = null)
    {
        $storeId = (int) $this->locator->getStore()->getId();

        $cachedSwayLocationTree = $this->getCacheManager()
            ->load($this->getSwayLocationTreeCacheId($storeId, (string) $filter));
        if (!empty($cachedSwayLocationTree)) {
            return $this->serializer->unserialize($cachedSwayLocationTree);
        }

        $locationTree = $this->retrieveLocationTree($storeId);

        $this->getCacheManager()->save(
            $this->serializer->serialize($locationTree),
            $this->getSwayLocationTreeCacheId($storeId, (string) $filter),
            [
                self::CACHE_TAG,
                \Magento\Framework\App\Cache\Type\Block::CACHE_TAG
            ]
        );

        return $locationTree;
    }

    /**
     * Get cache id for sway location tree.
     *
     * @param int $storeId
     * @param string $filter
     * @return string
     */
    private function getSwayLocationTreeCacheId(int $storeId, string $filter = ''): string
    {
        if ($this->session->getUser() !== null) {
            return self::SWAY_VIETNAM_LOCATION_TREE_ID
                . '_' . (string)$storeId
                . '_' . $this->session->getUser()->getAclRole()
                . '_' . $filter;
        }
        return self::SWAY_VIETNAM_LOCATION_TREE_ID
            . '_' . (string)$storeId
            . '_' . $filter;
    }

    /**
     * Retrieve tree of location with attributes.
     *
     * @param int $storeId
     * @return array|null
     */
    private function retrieveLocationTree(int $storeId) : ?array
    {
        $collection = $this->locationCollection
            ->addFieldToSelect(['name', 'parent_id']);

        $locationById = [
            self::TREE_ROOT_ID => [
                'value' => self::TREE_ROOT_ID,
                'optgroup' => null,
            ],
        ];
        foreach ($collection as $location) {
            foreach ([$location->getData('vietnamlocation_id'), $location->getData('parent_id')] as $locationId) {
                if (!isset($locationById[$locationId])) {
                    $locationById[$locationId] = ['value' => $locationId];
                }
            }
            $locationById[$location->getData('vietnamlocation_id')]['is_active'] = 1;
            $locationById[$location->getData('vietnamlocation_id')]['label'] = $location->getData('name');
            $locationById[$location->getData('vietnamlocation_id')]['__disableTmpl'] = true;
            $locationById[$location->getData('parent_id')]['optgroup'][] = &$locationById[$location->getData('vietnamlocation_id')];
        }

        return $locationById[0]['optgroup'];
    }
}

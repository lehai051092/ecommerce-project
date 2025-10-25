<?php

namespace Sway\AdvancedReview\Model\Toolbar;

use Sway\AdvancedReview\Model\Sources\Filter;

class UrlBuilder
{
    public const MAGENTO_URL_PATH = 'review/product/listAjax';

    public const DIRECTION_PARAM_NAME = 'amreview_dir';

    public const SORT_PARAM_NAME = 'amreview_sort';

    public const STARS_PARAM_NAME = 'stars';

    public const IMAGE_PARAM_NAME = "image";

    /**
     * @var array
     */
    protected $availableParams = [
        self::DIRECTION_PARAM_NAME,
        self::SORT_PARAM_NAME,
        self::STARS_PARAM_NAME,
        self::IMAGE_PARAM_NAME,
        Filter::WITH_IMAGES,
        Filter::VERIFIED,
        Filter::RECOMMENDED
    ];

    /**
     * @var \Magento\Framework\App\Request\Http
     */
    private $request;

    /**
     * @var \Magento\Framework\UrlInterface
     */
    private $magentoUrlBuilder;

    /**
     * @var \Magento\Framework\Registry
     */
    private $coreRegistry;

    /**
     * @var \Sway\AdvancedReview\Helper\Config
     */
    private $config;

    public function __construct(
        \Magento\Framework\App\Request\Http $request,
        \Magento\Framework\UrlInterface $magentoUrlBuilder,
        \Magento\Framework\Registry $coreRegistry,
        \Sway\AdvancedReview\Helper\Config $config
    ) {
        $this->request = $request;
        $this->magentoUrlBuilder = $magentoUrlBuilder;
        $this->coreRegistry = $coreRegistry;
        $this->config = $config;
    }

    /**
     * @param string $type
     * @param string $value
     *
     * @return string
     */
    public function generateUrl($type, $value)
    {
        $params = $this->collectParams();

        if ($value === null) {
            unset($params[self::IMAGE_PARAM_NAME],$params[$type]);
        } else {
            if ($type == self::IMAGE_PARAM_NAME) {
                unset($params[self::STARS_PARAM_NAME]);
            } elseif ($type == self::STARS_PARAM_NAME) {
                unset($params[self::IMAGE_PARAM_NAME]);
            }
            $params[$type] = $value;
        }

        $params['_secure'] = $this->request->isSecure();
        if ($this->getProduct()) {
            $params['id'] = $this->getProduct()->getId();
        }
        return $this->magentoUrlBuilder->getUrl(
            self::MAGENTO_URL_PATH,
            $params
        );
    }

    /**
     * @return array
     */
    public function collectParams()
    {
        $result = [];

        $defaultSorting = $this->config->getSortOrder();
        if ($defaultSorting && is_array($defaultSorting)) {
            $defaultSorting = array_keys($defaultSorting);
            $first = array_shift($defaultSorting);
            $result[self::SORT_PARAM_NAME] = $first;
        }
        foreach ($this->request->getParams() as $param => $value) {
            if (in_array($param, $this->availableParams)) {
                $result[$param] = $value;
            }
        }

        return $result;
    }

    /**
     * Retrieve current product model
     *
     * @return \Magento\Catalog\Model\Product
     */
    protected function getProduct()
    {
        return $this->coreRegistry->registry('product');
    }
}

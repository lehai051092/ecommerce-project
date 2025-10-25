<?php
declare(strict_types=1);

namespace Sway\Search\Block\Widget;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\Template;
use Sway\Catalog\Helper\Catalog;
use Sway\Catalog\Model\Product\ProductBestSellers;

class FormHotkeys extends Template
{
    /**
     * @var Catalog
     */
    protected $catalogHelper;

    /**
     * @var ProductBestSellers
     */
    protected $productBestSellers;

    /**
     * @var ProductRepositoryInterface
     */
    protected $productRepository;

    /**
     * FormHotkeys constructor.
     * @param Template\Context $context
     * @param Catalog $catalogHelper
     * @param ProductBestSellers $productBestSellers
     * @param ProductRepositoryInterface $productRepository
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        Catalog $catalogHelper,
        ProductBestSellers $productBestSellers,
        ProductRepositoryInterface $productRepository,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->catalogHelper = $catalogHelper;
        $this->productBestSellers = $productBestSellers;
        $this->productRepository = $productRepository;
    }

    /**
     * @inheritdoc
     */
    public function _construct()
    {
        parent::_construct();

        // default template location
        $this->setTemplate('Sway_Search::widget/form-hotkeys.phtml');
    }

    /**
     * @return Collection
     * @throws NoSuchEntityException
     */
    public function getHotkeyData()
    {
        if (!$this->catalogHelper->isActiveHotkeys()) {
            return null;
        }

        $storeId = $this->_storeManager->getStore()->getId();
        $period = $this->catalogHelper->getPeriodHotkeysBestSellers();
        $hotkeysCount = $this->catalogHelper->getHotkeysCount();
        return $this->productBestSellers->getProductBestSellersCollection($storeId, $period, $hotkeysCount);
    }

    /**
     * @param int $id
     * @return ProductInterface
     * @throws NoSuchEntityException
     */
    public function getProductById(int $id)
    {
        return $this->productRepository->getById($id);
    }
}

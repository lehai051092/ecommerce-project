<?php

namespace Sway\Product\Block;

use Magento\Backend\Block\Template\Context;
use Magento\Catalog\Model\ProductFactory;
use Magento\CatalogInventory\Model\Stock\StockItemRepository;
use Magento\Framework\App\Request\Http;
use Magento\Framework\View\Element\Template;

class DetailProduct extends Template
{
    /**
     * @var Http
     */
    protected $request;
    /**
     * @var ProductFactory
     */
    protected $product;
    /**
     * @var StockItemRepository
     */
    protected $stockItemRepository;

    /**
     * @param Context $context
     * @param Http $request
     * @param ProductFactory $product
     * @param StockItemRepository $stockItemRepository
     * @param array $data
     */
    public function __construct(
        Context             $context,
        Http                $request,
        ProductFactory      $product,
        StockItemRepository $stockItemRepository,
        array               $data = [])
    {
        $this->request = $request;
        $this->product = $product;
        $this->stockItemRepository = $stockItemRepository;
        parent::__construct($context, $data);
    }

    /**
     * @return float|string
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getQty(): float|string
    {
        $productId = $this->request->getParam('id');
        $productStock = $this->stockItemRepository->get($productId);
        $productDetails = $this->product->create()->load($productId);
        $proType = $productDetails->getTypeId();
        if ($proType != 'configurable' && $proType != 'bundle' && $proType != 'grouped') {
            return $productStock->getQty();
        } else {
            return 100;
        }
    }
}

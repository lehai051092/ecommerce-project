<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Plugin\Catalog\Controller\Adminhtml\Product;

use Magento\Catalog\Controller\Adminhtml\Product\Initialization\Helper;
use Magento\Catalog\Model\Product;
use Magento\Framework\App\RequestInterface;

class InitializationPlugin
{
    /**
     * @var RequestInterface
     */
    protected $request;

    /**
     * Constructor
     *
     * @param RequestInterface $request
     */
    public function __construct(
        RequestInterface $request
    ) {
        $this->request = $request;
    }

    public function afterInitialize(Helper $subject, $result, Product $product)
    {
        $productData = $this->request->getPost('product', []);
        if (isset($productData['sway_dove_express_pickup_store'])) {
            $result->setSwayLocation($productData['sway_dove_express_pickup_store']);
        }

        return $result;
    }
}

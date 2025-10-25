<?php
declare(strict_types=1);

namespace Sway\VietnamLocation\Plugin\Catalog\Controller\Adminhtml\Product;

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
        if (isset($productData['sway_vietnam_location'])) {
            foreach ($productData['sway_vietnam_location'] as $key => $localtion) {
                if (!$localtion) {
                    unset($productData['sway_vietnam_location'][$key]);
                }
            }
            $result->setSwayVietnamLocation(implode(',', $productData['sway_vietnam_location'] ?? []));
        }else {
            $result->setSwayVietnamLocation();
        }

        return $result;
    }
}

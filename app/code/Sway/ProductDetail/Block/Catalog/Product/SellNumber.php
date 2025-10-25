<?php

namespace Sway\ProductDetail\Block\Catalog\Product;
use Magento\Catalog\Block\Product\View;
class SellNumber extends View
{
    public function getProductNumberSell(){
        $product = $this->getProduct();
        return ($product->getNumberSell() > 10) ? $product->getNumberSell(): '10+';
    }
}

<?php

namespace Sway\Marketplace\Plugin;

use Webkul\Marketplace\Controller\Product\SaveProduct;

class SaveVietNamLocation
{
    /**
     * @param SaveProduct $subject
     * @param int $sellerId
     * @param mixed[] $wholedata
     * @return array
     */
    public function beforeSaveProductData(SaveProduct $subject, $sellerId, $wholedata): array
    {
        // TODO: Implement plugin method.
        if (array_key_exists("product", $wholedata) &&
            array_key_exists("sway_vietnam_location", $wholedata["product"])) {
            $wholedata['product']["sway_vietnam_location"] = implode(",", $wholedata['product']['sway_vietnam_location']);
        } else {
            $wholedata['product']["sway_vietnam_location"] = null;
        }
        return [$sellerId, $wholedata];
    }
}

<?php

namespace Sway\Marketplace\Plugin;

use Webkul\Marketplace\Block\Product\Helper\Form\Gallery\Content;

class FormGalleryContent
{
    /**
     * @param Content $subject
     * @param array $result
     * @return array
     */
    public function afterGetAllowedMediaAttributes(Content $subject, array $result): array
    {
       $result[] = "sway_products_image_homepage";
       return $result;
    }
}

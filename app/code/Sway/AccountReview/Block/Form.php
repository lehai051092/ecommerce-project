<?php
declare(strict_types=1);

namespace Sway\AccountReview\Block;

class Form extends \Magento\Review\Block\Form
{
    public $productId;

    /**
     * @return int
     */
    public function getProductId()
    {
       return $this->productId;
    }

    /**
     * @param $productId
     * @return void
     */
    public function setProductIdReview($productId) {
        $this->productId = $productId;
    }

}

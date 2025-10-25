<?php

namespace Sway\Product\Api;

interface ProductInterface
{
    /**
     * Get product by sku
     *
     * @param string $sku
     * @return object
     */
    public function get($sku);

    /**
     * Get reviews list of product
     *
     * @param string $sku
     * @return object
     */
    public function getReviews($sku);

    /**
     * Get statistic of product
     *
     * @param string $sku
     * @return object
     */
    public function getStatistic($sku);

    /**
     * Get allow location of product
     *
     * @param string $sku
     * @return object
     */
    public function getLocation($sku);
}

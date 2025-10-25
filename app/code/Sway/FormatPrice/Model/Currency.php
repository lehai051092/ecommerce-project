<?php
namespace Sway\FormatPrice\Model;

use Magento\Directory\Model\Currency as ModelCurrency;

class Currency extends ModelCurrency
{

    /**
     * Return formatted currency
     *
     * @param float $price
     * @param array $options
     *
     * @return string
     */
    public function formatTxt($price, $options = [])
    {
        // for Sway
        $options['precision'] = 0;

        return parent::formatTxt($price, $options);
    }
}

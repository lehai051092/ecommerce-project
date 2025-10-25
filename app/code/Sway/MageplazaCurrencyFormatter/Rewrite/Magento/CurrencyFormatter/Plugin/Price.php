<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\MageplazaCurrencyFormatter\Rewrite\Magento\CurrencyFormatter\Plugin;

use Magento\Framework\Currency\Data\Currency;
use Magento\Framework\Currency\Exception\CurrencyException;
use Magento\Framework\Exception\NoSuchEntityException;

class Price extends \Mageplaza\CurrencyFormatter\Plugin\Component\Price
{
    /**
     * @param string $currency
     * @param mixed $price
     * @param null $storeId
     *
     * @return mixed|string
     * @throws NoSuchEntityException|CurrencyException
     */
    public function formatCurrencyText($currency, $price, $storeId = null)
    {
        $locale = $this->getLocaleCode();
        $original = $this->_defaultFormat->getFormat($locale, $currency);
        $config = $this->getFormatByCurrency($currency, $storeId);
        $decimal = (int) $config['decimal_number'];
        if (!is_numeric($price)) {
            $price = $this->_localeFormat->getNumber($price);
        }
        $price = sprintf('%d', $price);
        $options['precision'] = $decimal;
        $options['display'] = Currency::NO_SYMBOL;
        $firstResult = number_format((int) $price, $decimal, $config['decimal_separator'], $config['group_separator']);
        $finalResult = $this->_helperData->getDirectoryCurrency($firstResult, $decimal, $original, $config);

        return $finalResult;
    }
}


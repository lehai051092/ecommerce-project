<?php
declare(strict_types=1);

namespace Sway\MageplazaCurrencyFormatter\Rewrite\Plugin\Directory;

use Magento\Framework\Currency\Exception\CurrencyException;
use Magento\Framework\Exception\NoSuchEntityException;

class Currency extends \Mageplaza\CurrencyFormatter\Plugin\Directory\Currency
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
        $options['display'] = \Magento\Framework\Currency\Data\Currency::NO_SYMBOL;
        $firstResult = number_format((int) $price, $decimal, $config['decimal_separator'], $config['group_separator']);
        $finalResult = $this->_helperData->getDirectoryCurrency($firstResult, $decimal, $original, $config);

        return $finalResult;
    }
}

<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_Customoption
 * @author    Webkul
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Sway\Marketplace\Block;

use Webkul\Customoption\Block\Options\Option as WebkulOption;

class Option extends WebkulOption
{
    public function getTypeSelectHtml()
    {
        $optionsType = [$this->_optionType->toOptionArray()[0]];
        foreach ($this->_optionType->toOptionArray() as $option) {
            if (isset($option['value']) && is_array($option['value'])) {
                foreach ($option['value'] as $optionValue) {
                    if (isset($optionValue['value']) && $optionValue['value'] == 'drop_down') {
                        $optionsType[] = [
                            'value' => [$optionValue],
                            'label' => $option['label'],
                            'optgroup-name' => $option['optgroup-name']
                        ];
                    }
                } 
            }
        }

        $select = $this->getLayout()->createBlock(
            \Magento\Framework\View\Element\Html\Select::class
        )->setData(
            [
                'id' => $this->getFieldId() . '_<%- data.id %>_type',
                'class' => 'select select-product-option-type required-option-select',
            ]
        )->setName(
            $this->getFieldName() . '[<%- data.id %>][type]'
        )->setOptions(
            $optionsType
        );

        return $select->getHtml();
    }
}

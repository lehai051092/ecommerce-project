<?php
declare(strict_types=1);

namespace Sway\Checkout\Block\Checkout;

use Magento\Checkout\Block\Checkout\LayoutProcessorInterface;

/**
 * Class Sway\Checkout\Block\Checkout\ShippingAddressAttributes
 */
class ShippingAddressAttributes implements LayoutProcessorInterface
{
    /**
     * @var array
     */
    private $jsLayout;

    /**
     * {@inheritdoc}
     */
    public function process($jsLayout)
    {
        $this->jsLayout = $jsLayout;
        $attributes = [
            [
                'code' => 'province_code',
                'label' => 'Province',
                'sortOrder' => 200
            ],
            [
                'code' => 'district_code',
                'label' => 'District',
                'sortOrder' => 210
            ],
//            [
//                'code' => 'ward_code',
//                'label' => 'Ward',
//                'sortOrder' => 220
//            ]
        ];

//        foreach ($attributes as $attribute) {
//            $this->addField($attribute['code'], $attribute['label'], $attribute['sortOrder']);
//        }

        $street = $this->jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']
        ['shippingAddress']['children']['shipping-address-fieldset']['children']['street'];
        unset($this->jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']
            ['shippingAddress']['children']['shipping-address-fieldset']['children']['street']);
        $street['children'][0]['config']['elementTmpl'] ='Sway_Customer/address/field/textarea';
        $street['children'][0]['config']['placeholder'] = __('Địa chỉ cụ thể');
        $street['children'][0]['component'] = 'Sway_Checkout/js/view/form/address/abstract';
        $this->jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']
        ['shippingAddress']['children']['province-fieldset']['children']['street'] = $street;

        return $this->jsLayout;
    }

    /**
     * @param  string $attrCode
     * @param  string $attrLabel
     * @param  int $sortOrder
     * @return void
     */
    private function addField($attrCode, $attrLabel, $sortOrder)
    {
        $customField = [
            'component' => 'Sway_Customer/js/view/address/' . str_replace('_', '-', $attrCode),
            'config' => [
                // customScope is used to group elements within a single form (e.g. they can be validated separately)
                'customScope' => 'shippingAddress.custom_attributes',
                'customEntry' => null,
                'template' => 'ui/form/field',
                'elementTmpl' => 'ui/form/element/select'
            ],
            'dataScope' => 'shippingAddress.custom_attributes' . '.' . $attrCode,
            'label' => $attrLabel,
            'provider' => 'checkoutProvider',
            'sortOrder' => $sortOrder,
            'validation' => [
                'required-entry' => true
            ],
            'filterBy' => null,
            'customEntry' => null,
            'visible' => true,
            'value' => '' // value field is used to set a default value of the attribute
        ];

        $this->jsLayout['components']['checkout']['children']['steps']['children']['shipping-step']['children']
        ['shippingAddress']['children']['shipping-address-fieldset']['children'][$attrCode] = $customField;

    }
}

<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\Catalog\Preference\Magento\Catalog\Block\Adminhtml;

use Magento\Backend\Block\Widget\Context;
use Magento\Backend\Model\Auth\Session;
use Magento\Catalog\Model\Product\Type;
use Magento\Catalog\Model\Product\TypeFactory;
use Magento\Catalog\Model\ProductFactory;

class Product extends \Magento\Catalog\Block\Adminhtml\Product
{
    /**
     * @var Session
     */
    private Session $authSession;

    /**
     * @param Context $context
     * @param TypeFactory $typeFactory
     * @param ProductFactory $productFactory
     * @param Session $authSession
     * @param array $data
     */
    public function __construct(
        Context $context,
        TypeFactory $typeFactory,
        ProductFactory $productFactory,
        Session $authSession,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $typeFactory,
            $productFactory,
            $data
        );
        $this->authSession = $authSession;
    }

    /**
     * Prepare button and grid
     *
     * @return \Magento\Catalog\Block\Adminhtml\Product
     */
    protected function _prepareLayout()
    {
        parent::_prepareLayout();

        if ($this->authSession->getUser()->getRole()->getRoleName() === 'Agency') {
            $this->buttonList->remove('add_new');
        }
    }

    private array $typeInvalid = [
        'configurable',
        'grouped',
        'virtual',
        'downloadable',
    ];

    /**
     * Retrieve options for 'Add Product' split button
     *
     * @return array
     */
    protected function _getAddProductButtonOptions()
    {
        $splitButtonOptions = [];
        $types = $this->_typeFactory->create()->getTypes();
        uasort(
            $types,
            function ($elementOne, $elementTwo) {
                return ($elementOne['sort_order'] < $elementTwo['sort_order']) ? -1 : 1;
            }
        );

        foreach ($types as $typeId => $type) {
            if (array_contains($this->typeInvalid, $typeId)) {
                continue;
            }

            $splitButtonOptions[$typeId] = [
                'label' => __($type['label']),
                'onclick' => "setLocation('" . $this->_getProductCreateUrl($typeId) . "')",
                'default' => Type::DEFAULT_TYPE == $typeId,
            ];
        }

        return $splitButtonOptions;
    }
}

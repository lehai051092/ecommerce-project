<?php
declare(strict_types=1);

namespace Sway\Marketplace\Preference\Ui\DataProvider\Product\Form\Modifier;

use Magento\Backend\Model\Auth\Session;
use Magento\Framework\Registry;
use Magento\Ui\Component\Form\Element\DataType\Text;
use Magento\Ui\Component\Form\Element\Select;
use Magento\Ui\Component\Form\Field;
use Webkul\Marketplace\Helper\Data;

class AssignSeller extends \Webkul\Marketplace\Ui\DataProvider\Product\Form\Modifier\AssignSeller
{
    /**
     * @var Session
     */
    protected $authSession;

    /**
     * @param Registry $coreRegistry
     * @param Data $helper
     * @param Session $authSession
     */
    public function __construct(
        Registry $coreRegistry,
        Data $helper,
        Session $authSession
    ) {
        parent::__construct($coreRegistry, $helper);
        $this->authSession = $authSession;
    }

    /**
     * GetSellerField is used to show the field for assign seller.
     *
     * @return mixed
     */
    public function getSellerField()
    {
        $sellerId = $this->getProductSeller();
        $adminRoleName = $this->authSession->getUser()->getRole()->getRoleName();

        return [
            'arguments' => [
                'data' => [
                    'config' => [
                        'label' => __('Select Seller'),
                        'componentType' => Field::NAME,
                        'formElement' => Select::NAME,
                        'dataScope' => 'seller_id',
                        'dataType' => Text::NAME,
                        'sortOrder' => 10,
                        'options' => $this->helper->getSellerList(),
                        'value' => $sellerId,
                        'disabled' => $sellerId || array_key_exists($adminRoleName, ['SYSTEM ADMIN', 'Admin'])
                    ],
                ],
            ],
        ];
    }
}

<?php
declare(strict_types=1);

namespace Sway\Marketplace\Block\Adminhtml\Customer\Edit;

use Magento\Backend\Block\Template\Context;
use Magento\Backend\Block\Widget\Form\Generic;
use Magento\Customer\Controller\RegistryConstants;
use Magento\Customer\Model\CustomerFactory;
use Magento\Framework\Data\FormFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Registry;
use Magento\Ui\Component\Layout\Tabs\TabInterface;
use Sway\Marketplace\Block\Adminhtml\Customer\Edit\Tab\AddPasswordJs;

/**
 * Customer account form block.
 */
class AddPasswordTab extends Generic implements TabInterface
{
    /**
     * @var CustomerFactory
     */
    protected $customerFactory;

    /**
     * Construct
     *
     * @param Context $context
     * @param Registry $registry
     * @param FormFactory $formFactory
     * @param CustomerFactory $customerFactory
     * @param array $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        FormFactory $formFactory,
        CustomerFactory $customerFactory,
        array $data = []
    ) {
        parent::__construct($context, $registry, $formFactory, $data);
        $this->customerFactory = $customerFactory;
    }

    /**
     * Get customer id
     *
     * @return string|null
     */
    public function getCustomerId()
    {
        return $this->_coreRegistry->registry(RegistryConstants::CURRENT_CUSTOMER_ID);
    }

    /**
     * Get tab label
     *
     * @return \Magento\Framework\Phrase
     */
    public function getTabLabel()
    {
        return __('Do You Want To Make Password For This Customer ?');
    }

    /**
     * Get Tab title
     *
     * @return \Magento\Framework\Phrase
     */
    public function getTabTitle()
    {
        return __('Do You Want To Make Password For This Customer ?');
    }

    /**
     * Can show tab
     *
     * @return bool
     */
    public function canShowTab()
    {
        $customer = $this->customerFactory->create()->load($this->getCustomerId());
        if (!$customer) {
            return false;
        }

        if ($customer->getPasswordHash()) {
            return false;
        }

        return true;
    }

    /**
     * Is hidden
     *
     * @return bool
     */
    public function isHidden()
    {
        return false;
    }

    /**
     * Tab class getter.
     *
     * @return string
     */
    public function getTabClass()
    {
        return '';
    }

    /**
     * Return URL link to Tab content.
     *
     * @return string
     */
    public function getTabUrl()
    {
        return '';
    }

    /**
     * Tab should be loaded trough Ajax call.
     *
     * @return bool
     */
    public function isAjaxLoaded()
    {
        return false;
    }

    /**
     * Init form
     *
     * @return AddPasswordTab
     * @throws LocalizedException
     */
    public function initForm()
    {
        if (!$this->canShowTab()) {
            return $this;
        }
        /**@var \Magento\Framework\Data\Form $form */
        $form = $this->_formFactory->create();
        $form->setHtmlIdPrefix('marketplace_');
        $fieldset = $form->addFieldset(
            'sway_password_fieldset',
            ['legend' => __('Do You Want To Make Password For This Customer?')]
        );


        $fieldset->addField(
            'password',
            'password',
            [
                'name' => 'password',
                'data-form-part' => $this->getData('target_form'),
                'label' => __('Password'),
                'title' => __('Password'),
                'value' => '',
            ]
        );

        $fieldset->addField(
            'confirm_password',
            'password',
            [
                'name' => 'confirm_password',
                'data-form-part' => $this->getData('target_form'),
                'label' => __('Confirm Password'),
                'title' => __('Confirm Password'),
                'value' => '',
            ]
        );

        $this->setForm($form);

        return $this;
    }

    /**
     * To html
     *
     * @return string
     * @throws LocalizedException
     */
    protected function _toHtml()
    {
        if ($this->canShowTab()) {
            $this->initForm();

            return parent::_toHtml();
        } else {
            return '';
        }
    }

    /**
     * Prepare the layout.
     *
     * @return string
     * @throws LocalizedException
     */
    public function getFormHtml()
    {
        $html = parent::getFormHtml();
        $html .= $this->getLayout()->createBlock(
            AddPasswordJs::class
        )->toHtml();

        return $html;
    }
}

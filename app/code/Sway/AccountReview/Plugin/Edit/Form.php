<?php

namespace Sway\AccountReview\Plugin\Edit;

class Form
{
    public function beforeSetForm(\Magento\Review\Block\Adminhtml\Edit\Form $object, $form)
    {

        $fieldset = $form->addFieldset(
            'review_image',
            ['legend' => __('Review Image'), 'class' => 'fieldset-wide']
        );

        $fieldset->addType('image_review', '\Sway\AccountReview\Block\Adminhtml\Renderer\LogoImage');
        $fieldset->addField('field_name', 'image_review', array(
            'label'     => __('')));

        return [$form];
    }
}

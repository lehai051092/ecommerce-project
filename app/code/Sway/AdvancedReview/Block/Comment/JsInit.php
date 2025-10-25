<?php

namespace Sway\AdvancedReview\Block\Comment;

use Magento\Framework\View\Element\Template;

class JsInit extends Template
{
    /**
     * @var string
     */
    protected $_template = 'Sway_AdvancedReview::comments/js.phtml';

    /**
     * @return string
     */
    public function getUpdateUrl()
    {
        return $this->getUrl('Sway_advancedreview/ajax_comment/update');
    }

    /**
     * @return string
     */
    public function getSubmitUrl()
    {
        return $this->getUrl('Sway_advancedreview/ajax_comment/add');
    }
}

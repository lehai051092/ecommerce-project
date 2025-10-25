<?php

namespace Sway\Api\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class Link extends Field
{
    /**
     * Render the element and add a custom link to the comment field.
     *
     * @param AbstractElement $element
     * @return string
     */
    protected function _getElementHtml(AbstractElement $element)
    {
        $element->setComment(
            'Thông tin đăng nhập ở đây chỉ phục vụ cho việc báo cáo với Bộ Công Thương, tham khảo <a href="https://dangkywebsitevoibocongthuong.com/huong-dan-thuc-hien-tich-hop-bao-cao-voi-he-thong-online-gov-vn" target="_blank"> ở đây </a> để biết thêm thông tin.'
        );

        return parent::_getElementHtml($element);
    }
}

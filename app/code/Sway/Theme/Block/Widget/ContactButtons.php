<?php
declare(strict_types=1);

namespace Sway\Theme\Block\Widget;

use Magento\Cms\Block\Widget\Block;
use Magento\Cms\Model\BlockFactory;
use Magento\Cms\Model\Template\FilterProvider;
use Magento\Framework\View\Element\Template\Context;

class ContactButtons extends Block
{
    /**
     * @var \Sway\Theme\Helper\ContactButtons
     */
    protected $contactButtonsHelper;

    /**
     * ContactButtons constructor.
     * @param Context $context
     * @param FilterProvider $filterProvider
     * @param BlockFactory $blockFactory
     * @param \Sway\Theme\Helper\ContactButtons $contactButtonsHelper
     * @param array $data
     */
    public function __construct(
        Context $context,
        FilterProvider $filterProvider,
        BlockFactory $blockFactory,
        \Sway\Theme\Helper\ContactButtons $contactButtonsHelper,
        array $data = []
    ) {
        parent::__construct(
            $context,
            $filterProvider,
            $blockFactory,
            $data
        );
        $this->contactButtonsHelper = $contactButtonsHelper;
    }

    /**
     * @return string
     */
    public function getCallTo()
    {
        return $this->contactButtonsHelper->getCallTo();
    }

    /**
     * @return string
     */
    public function getMessengerRedirectTo()
    {
        return $this->contactButtonsHelper->getMessengerRedirectTo();
    }

    /**
     * @return string
     */
    public function getZaloRedirectTo()
    {
        return $this->contactButtonsHelper->getZaloRedirectTo();
    }
}

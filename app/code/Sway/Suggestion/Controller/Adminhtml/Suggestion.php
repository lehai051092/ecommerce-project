<?php
declare(strict_types=1);

namespace Sway\Suggestion\Controller\Adminhtml;

abstract class Suggestion extends \Magento\Backend\App\Action
{

    const ADMIN_RESOURCE = 'Sway_Suggestion::sway_suggestion';

    protected $_coreRegistry;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Registry $coreRegistry
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Registry $coreRegistry
    ) {
        $this->_coreRegistry = $coreRegistry;
        parent::__construct($context);
    }

    /**
     * Init page
     *
     * @param \Magento\Backend\Model\View\Result\Page $resultPage
     * @return \Magento\Backend\Model\View\Result\Page
     */
    public function initPage($resultPage)
    {
        $resultPage->setActiveMenu(self::ADMIN_RESOURCE)
            ->addBreadcrumb(__('Sway'), __('Sway'))
            ->addBreadcrumb(__('Suggestion'), __('Suggestion'));
        return $resultPage;
    }
}

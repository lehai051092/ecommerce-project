<?php
declare(strict_types=1);

namespace Sway\AccountReview\Controller\Product;

class Review extends \Magento\Framework\App\Action\Action
{
    /**
     * @return void
     */
    public function execute()
    {
        $this->_view->loadLayout();
        $this->_view->renderLayout();
    }
}

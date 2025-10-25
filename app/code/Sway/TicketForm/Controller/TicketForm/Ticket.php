<?php


namespace Sway\TicketForm\Controller\TicketForm;


class Ticket extends \Magento\Framework\App\Action\Action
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

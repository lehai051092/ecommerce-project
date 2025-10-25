<?php
declare(strict_types=1);

namespace Sway\Customer\Plugin;

use Magento\Customer\Controller\Account\LoginPost;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\Result\RedirectFactory;
use Magento\Store\Model\StoreManagerInterface;

/**
 * redirect homepage after login
 */
class RedirectCustomUrl
{
    private $resultRedirectFactory;

    /**
     * After plugin login action
     *
     * @param RedirectFactory $resultRedirectFactory
     */
    public function __construct(
        RedirectFactory $resultRedirectFactory
    ) {
        $this->resultRedirectFactory = $resultRedirectFactory;
    }

    /**
     * @param LoginPost $subject
     * @param $result
     * @return Redirect
     */
    public function afterExecute(LoginPost $subject, $result)
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $resultRedirect->setPath("/home");
        return $resultRedirect;
    }
}

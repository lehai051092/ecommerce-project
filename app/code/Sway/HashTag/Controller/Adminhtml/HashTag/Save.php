<?php

namespace Sway\HashTag\Controller\Adminhtml\HashTag;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;
use Sway\HashTag\Model\HashTag;

class Save extends Action
{
    const MENU_ID = 'Sway_HashTag::save';

    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    protected $hashTag;

    /**
     * Index constructor.
     *
     * @param Context $context
     * @param PageFactory $resultPageFactory
     * @param HashTag $hashTag
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory,
        HashTag $hashTag
    ) {
        parent::__construct($context);

        $this->resultPageFactory = $resultPageFactory;
        $this->hashTag = $hashTag;
    }

    /**
     *
     * @return Page
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();
        $data['code'] = $this->getCodeByName($data['name']);

        try {

            $id =  isset($data['id']) && $data['id'] ? (int)$data['id'] : null;

            $postData = array(
                'name' => $data['name'],
                'code' => $data['code']
            );

            if ($id) {
                unset($postData['code']);
            }

            $this->hashTag->setData($postData)->setId($id);
            $this->hashTag->save();

            if ($id) {
                $this->messageManager->addSuccessMessage(__('HashTag has been saved.'));
            } else {
                $this->messageManager->addSuccessMessage(__('HashTag has been created.'));
            }
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(nl2br($e->getMessage()));
            return $resultRedirect->setPath('*/*/edit');
        }
        if ($this->getRequest()->getParam('back')) {
            return $resultRedirect->setPath('*/*/edit', ['entity_id' => $id, '_current' => true]);
        }

        return $resultRedirect->setPath('*/*/index');
    }

    protected function _isAllowed()
    {
        return true;
    }

    protected function getCodeByName($name)
    {
        $normalizeChars = array(
            'Š' => 'S', 'š' => 's', 'Đ' => 'D', 'Ž' => 'Z', 'ž' => 'z', 'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A',
            'Å' => 'A', 'Æ' => 'A', 'Ç' => 'C', 'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'Ì' => 'I', 'Í' => 'I', 'Î' => 'I',
            'Ï' => 'I', 'Ñ' => 'N', 'Ń' => 'N', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O', 'Ø' => 'O', 'Ù' => 'U', 'Ú' => 'U',
            'Û' => 'U', 'Ü' => 'U', 'Ý' => 'Y', 'Þ' => 'B', 'ß' => 'Ss', 'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
            'å' => 'a', 'æ' => 'a', 'ç' => 'c', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i',
            'ï' => 'i', 'ð' => 'o', 'ñ' => 'n', 'ń' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ø' => 'o', 'ù' => 'u',
            'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'ý' => 'y', 'þ' => 'b', 'ÿ' => 'y', 'ƒ' => 'f',
            'ă' => 'a', 'î' => 'i', 'â' => 'a', 'ș' => 's', 'ț' => 't', 'Ă' => 'A', 'Î' => 'I', 'Â' => 'A', 'Ș' => 'S', 'Ț' => 'T',
        );

        return '#' . strtr(str_replace(' ', '', $name), $normalizeChars);
    }
}

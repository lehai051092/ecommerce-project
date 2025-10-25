<?php
declare(strict_types=1);

namespace Sway\Marketplace\Block\Adminhtml\Form\Field;

use Magento\Framework\View\Element\Html\Select;
use Magento\User\Model\ResourceModel\User\CollectionFactory as UserCollectionFactory;


/**
 * Class Sway\Marketplace\Block\Adminhtml\Form\Field\Agency
 */
class Agency extends Select
{
    /**
     * @var UserCollectionFactory
     */
    private $agencyCollectionFactory;

    /**
     * @param UserCollectionFactory $agencyCollectionFactory
     * @param \Magento\Framework\View\Element\Context $context
     * @param array $data
     */
    public function __construct(
        UserCollectionFactory $agencyCollectionFactory,
        \Magento\Framework\View\Element\Context $context,
        array $data = []
    ) {
        $this->agencyCollectionFactory = $agencyCollectionFactory;
        parent::__construct($context, $data);
    }

    /**
     * Set "name" for <select> element
     *
     * @param string $value
     * @return $this
     */
    public function setInputName($value)
    {
        return $this->setName($value);
    }

    /**
     * Set "id" for <select> element
     *
     * @param $value
     * @return $this
     */
    public function setInputId($value)
    {
        return $this->setId($value);
    }

    /**
     * Render block HTML
     *
     * @return string
     */
    public function _toHtml(): string
    {
        if (!$this->getOptions()) {
            $this->setOptions($this->getSourceOptions());
        }
        return parent::_toHtml();
    }

    private function getSourceOptions(): array
    {
        $listAdmins = $this->agencyCollectionFactory->create();
        $options = [];
        foreach ($listAdmins as $admin) {
            $options[] = [
                'label' => sprintf('%s %s (%s)', $admin->getFirstName(), $admin->getLastName(), $admin->getUserName()),
                'value' => $admin->getUserId()
            ];
        }

        return $options;
    }
}

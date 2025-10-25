<?php
declare(strict_types=1);

namespace Sway\Marketplace\Block\Adminhtml\Form\Field;

use Magento\Config\Block\System\Config\Form\Field\FieldArray\AbstractFieldArray;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Sway\Marketplace\Block\Adminhtml\Form\Field\Agency;

/**
 * Class Sway\Marketplace\Block\Adminhtml\Form\Field\AgencyCodeMapping
 */
class AgencyCodeMapping extends AbstractFieldArray
{
    /**
     * @var Agency
     */
    private $agencyRenderer;

    /**
     * Prepare rendering the new field by adding all the needed columns
     */
    protected function _prepareToRender()
    {
        $this->addColumn('agency', [
            'label' => __('Agency'),
            'renderer' => $this->getAgencyRenderer()
        ]);
        $this->addColumn('agency_code', ['label' => __('Code'), 'class' => 'required-entry']);

        $this->_addAfter = false;
        $this->_addButtonLabel = __('Add');
    }

    /**
     * Prepare existing row data object
     *
     * @param DataObject $row
     * @throws LocalizedException
     */
    protected function _prepareArrayRow(DataObject $row): void
    {
        $options = [];

        $agency = $row->getAgency();
        if ($agency !== null) {
            $options['option_' . $this->getAgencyRenderer()->calcOptionHash($agency)] = 'selected="selected"';
        }

        $row->setData('option_extra_attrs', $options);
    }

    /**
     * @return Agency
     * @throws LocalizedException
     */
    private function getAgencyRenderer()
    {
        if (!$this->agencyRenderer) {
            $this->agencyRenderer = $this->getLayout()->createBlock(
                Agency::class,
                '',
                ['data' => ['is_render_to_js_template' => true]]
            );
        }
        return $this->agencyRenderer;
    }
}

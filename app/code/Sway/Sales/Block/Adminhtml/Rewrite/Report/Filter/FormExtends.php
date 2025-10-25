<?php

namespace Sway\Sales\Block\Adminhtml\Rewrite\Report\Filter;

use \Magento\Sales\Block\Adminhtml\Report\Filter\Form\Order;
use \Sway\Sales\Helper\PendingReportConfig;
use \Magento\Framework\App\Request\Http;
use \Magento\Backend\Block\Template\Context;
use \Magento\Framework\Registry;
use \Magento\Framework\Data\FormFactory;
use \Magento\Sales\Model\Order\ConfigFactory;
class FormExtends extends Order
{
    /**
     * Order config
     *
     * @var \Magento\Sales\Model\Order\ConfigFactory
     */
    protected $_orderConfig;

    /**
     * @var PendingReportConfig
     */
    protected $pendingReportConfig;

    /**
     * @var Http
     */
    protected $requestParams;

    /**
     * @param Context $context
     * @param Registry $registry
     * @param FormFactory $formFactory
     * @param ConfigFactory $orderConfig
     * @param pendingReportConfig $pendingReportConfig
     * @param array $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        FormFactory $formFactory,
        ConfigFactory $orderConfig,
        PendingReportConfig $pendingReportConfig,
        Http $requestParams,
        array $data = []
    ) {
        $this->pendingReportConfig = $pendingReportConfig;
        $this->requestParams = $requestParams;
        parent::__construct($context, $registry, $formFactory, $orderConfig, $data);
    }
    protected function _prepareForm()
    {
        $params = $this->requestParams->getParams();

        $isPendingReportEnabled = $this->pendingReportConfig->isPendingReportEnabled($params);

        parent::_prepareForm();

        if ($isPendingReportEnabled) {
            $fieldset = $this->getForm()->getElement('base_fieldset');

            $fieldset->removeField('order_statuses');

            $statuses = $this->_orderConfig->create()->getStatuses();

            $values = [];
            foreach ($statuses as $code => $label) {
                $values[] = ['label' => __($label), 'value' => $code];
            }


            $fieldset->addField(
                'order_statuses',
                'multiselect',
                [
                    'name' => 'order_statuses',
                    'label' => '',
                    'values' => $values,
                    'display' => 'none'
                ],
                'show_order_statuses'
            );

            return $this;
        }
    }
}

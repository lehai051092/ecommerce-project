<?php
/**
 * Copyright ©  All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\History;

use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;
use Sway\DoveExpressShipping\Model\ResourceModel\History\CollectionFactory;

class DataProvider extends AbstractDataProvider
{

    /**
     * @var array
     */
    protected $loadedData;
    /**
     * @inheritDoc
     */
    protected $collection;

    /**
     * @var DataPersistorInterface
     */
    protected $dataPersistor;


    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param DataPersistorInterface $dataPersistor
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        DataPersistorInterface $dataPersistor,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->dataPersistor = $dataPersistor;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * @inheritDoc
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
        $items = $this->collection->getItems();
        foreach ($items as $model) {
            $this->loadedData[$model->getId()] = $model->getData();
        }
        $data = $this->dataPersistor->get('sway_dove_express_shipping_history');

        if (!empty($data)) {
            $model = $this->collection->getNewEmptyItem();
            $model->setData($data);
            $this->loadedData[$model->getId()] = $model->getData();
            $this->dataPersistor->clear('sway_dove_express_shipping_history');
        }

        $result = $this->handleEditData($this->loadedData, $model);
        $this->loadedData[$model->getId()] = array_merge($this->loadedData[$model->getId()], $result);

        return $this->loadedData;
    }

    /**
     * @param $loadedData
     * @param $model
     * @return array
     */
    private function handleEditData($loadedData, $model)
    {
        $result = [];
        $requestData = json_decode($loadedData[$model->getId()]['request_data']);

        $result['C_TENKH'] = $requestData->C_TENKH;
        $result['C_TELGUI'] = $requestData->C_TELGUI;
        $result['C_DIACHIGUI'] = $requestData->C_DIACHIGUI;
        $result['FK_QUANHUYENGUI_HIDE'] = $requestData->FK_QUANHUYENGUI;
        $result['FK_QUANHUYENGUI'] = $requestData->FK_QUANHUYENGUI;
        $result['C_NGUOINHAN'] = $requestData->C_NGUOINHAN;
        $result['C_TELNHAN'] = $requestData->C_TELNHAN;
        $result['C_DIACHINHAN'] = $requestData->C_DIACHINHAN;
        $result['FK_QUANHUYEN_HIDE'] = $requestData->FK_QUANHUYEN;
        $result['FK_QUANHUYEN'] = $requestData->FK_QUANHUYEN;
        $result['C_BILL_KH'] = $requestData->C_BILL_KH;
        $result['C_BILL_CHECK'] = $requestData->C_BILL_CHECK;
        $result['C_KHOILUONG'] = $requestData->C_KHOILUONG;
        $result['C_GHICHUBATBUOC'] = $requestData->C_GHICHUBATBUOC;
        $result['C_NOIDUNG'] = $requestData->C_NOIDUNG;
        $result['C_TIENTHUHO'] = $requestData->C_TIENTHUHO;
        $result['C_GIATRIHANGHOA'] = $requestData->C_GIATRIHANGHOA;
        $result['C_HINHTHUCTT'] = $requestData->C_HINHTHUCTT;

        return $result;
    }
}

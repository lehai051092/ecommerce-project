<?php


namespace Sway\TicketForm\Model;

use Sway\TicketForm\Model\ResourceModel\TicketForm\CollectionFactory;

class DataProvider extends \Magento\Ui\DataProvider\AbstractDataProvider
{
    protected $loadedData;
    protected $request;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        \Magento\Framework\App\RequestInterface $request,
        array $meta = [],
        array $data = []
    )
    {
        $this->collection = $collectionFactory->create();
        $this->request = $request;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * Get data
     *
     * @return array
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }
        $item = $this->collection->getFirstItem();
        $this->loadedData[$item->getId()] = $item->getData();
        if (empty($item->getIncrementId())) {
            $this->loadedData[$item->getId()]['hide_field'] = false;
        } else {
            $this->loadedData[$item->getId()]['hide_field'] = true;
        }
        return $this->loadedData;
    }
}

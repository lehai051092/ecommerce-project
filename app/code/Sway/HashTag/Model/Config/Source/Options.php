<?php

namespace Sway\HashTag\Model\Config\Source;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;
use Sway\HashTag\Model\ResourceModel\HashTag\CollectionFactory as HashTagCollectionFactory;

class Options extends AbstractSource
{
    protected $hashTagCollectionFactory;

    public function __construct(HashTagCollectionFactory $hashTagCollectionFactory)
    {
        $this->hashTagCollectionFactory = $hashTagCollectionFactory;
    }

    public function getAllOptions()
    {
        $options = [];
        if ($this->_options === null) {
            $options[] = [
                'label' => 'None',
                'value' => 0,
            ];
            $hashTagCollection = $this->hashTagCollectionFactory->create();
            foreach ($hashTagCollection->getData() as $hashTag) {
                $options[] = [
                    'label' => $hashTag['name'],
                    'value' =>  $hashTag['id'],
                ];
            }
            $this->_options = $options;
        }

        return $this->_options;
    }
}

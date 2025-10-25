<?php

namespace Sway\FormatPrice\Plugin\Ui\Component\Listing\Column;

use Magento\Ui\Component\Listing\Columns\Column;

class QtyRenderer extends Column
{
    /**
     * Prepare Data Source
     *
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                if (isset($item['qty'])) {
                    $item['qty'] = number_format($item['qty'], 0, '', '');
                }
            }
        }

        return $dataSource;
    }
}


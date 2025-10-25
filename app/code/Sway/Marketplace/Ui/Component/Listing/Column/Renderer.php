<?php

namespace Sway\Marketplace\Ui\Component\Listing\Column;


use Magento\Ui\Component\Listing\Columns\Column;

class Renderer extends Column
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
                if (isset($item['commission_rate'])) {
                    $item['commission_rate'] = number_format($item['commission_rate'], 2,);
                }
                if (isset($item['total_qty'])) {
                    $item['total_qty'] = number_format($item['total_qty'], 0,);
                }
            }
        }

        return $dataSource;
    }
}

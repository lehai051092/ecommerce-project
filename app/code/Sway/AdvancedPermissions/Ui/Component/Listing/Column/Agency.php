<?php
declare(strict_types=1);

namespace Sway\AdvancedPermissions\Ui\Component\Listing\Column;

use Magento\Ui\Component\Listing\Columns\Column;

/**
 * Class Sway\AdvancedPermissions\Ui\Component\Listing\Column\Agency
 */
class Agency extends Column
{
    /**
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource): array
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                $fName = $item['agency_firstname'] ?: '';
                $lName = $item['agency_lastname'] ?: '';
                $item[$this->getName()] = sprintf('%s %s', $fName, $lName);
            }
        }
        return $dataSource;
    }
}

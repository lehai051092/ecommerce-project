<?php
declare(strict_types=1);

namespace Sway\VietnamLocation\Model\Setup;

use Exception;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\File\Csv;
use Magento\Framework\Setup\SampleData\Context as SampleDataContext;
use Magento\Framework\Setup\SampleData\FixtureManager;
use Sway\VietnamLocation\Api\Data\VietnamLocationInterface;
use Sway\VietnamLocation\Model\VietnamLocationFactory;

class LocationData
{
    /**
     * @var FixtureManager
     */
    private FixtureManager $fixtureManager;

    /**
     * @var Csv
     */
    private Csv $csvReader;

    /**
     * @var VietnamLocationFactory
     */
    private VietnamLocationFactory $vietnamLocationFactory;

    /**
     * VietnamProvinces constructor.
     * @param SampleDataContext $sampleDataContext
     * @param VietnamLocationFactory $vietnamLocationFactory
     */
    public function __construct(
        SampleDataContext $sampleDataContext,
        VietnamLocationFactory $vietnamLocationFactory
    ) {
        $this->fixtureManager = $sampleDataContext->getFixtureManager();
        $this->csvReader = $sampleDataContext->getCsvReader();
        $this->vietnamLocationFactory = $vietnamLocationFactory;
    }

    /**
     * @param array $fixtures
     * @throws LocalizedException
     * @throws Exception
     */
    public function installVietnamLocationData(array $fixtures)
    {
        $rootLocationData = $this->readCsv($fixtures);
        if (count($rootLocationData) > 0) {
            foreach ($rootLocationData as $location) {
                $obj = $this->vietnamLocationFactory->create();
                $obj->setData(VietnamLocationInterface::PARENT_ID, $location['parent_id']);
                $obj->setData(VietnamLocationInterface::CODE, $location['code']);
                $obj->setData(VietnamLocationInterface::NAME, $location['name']);
                $obj->setData(VietnamLocationInterface::CODENAME, $location['codename']);
                $obj->setData(VietnamLocationInterface::TYPE, $location['type']);
                $obj->setData(VietnamLocationInterface::REGION_CODE, $location['region_code']);
                $obj->setData(VietnamLocationInterface::PROVINCE_CODE, $location['province_code']);
                $obj->setData(VietnamLocationInterface::DISTRICT_CODE, $location['district_code']);
                $obj->save();
            }
        }
    }

    /**
     * @param array $fixtures
     * @return array
     * @throws LocalizedException
     */
    private function readCsv(array $fixtures)
    {
        $result = [];

        foreach ($fixtures as $fileName) {
            $fileName = $this->fixtureManager->getFixture($fileName);
            if (!file_exists($fileName)) {
                continue;
            }

            $rows = $this->csvReader->getData($fileName);
            $header = array_shift($rows);
            foreach ($rows as $row) {
                $data = [];
                foreach ($row as $key => $value) {
                    $data[$header[$key]] = $value;
                }
                $result[] = $data;
            }
        }

        return $result;
    }

}

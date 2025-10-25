<?php
declare(strict_types=1);

namespace Sway\DoveExpressShipping\Model\Setup;

use Exception;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\File\Csv;
use Magento\Framework\Filesystem\Io\File;
use Magento\Framework\Setup\SampleData\Context as SampleDataContext;
use Magento\Framework\Setup\SampleData\FixtureManager;
use Sway\DoveExpressShipping\Model\PickupLocationFactory;

class PickupLocation
{
    /**
     * @var FixtureManager
     */
    protected $fixtureManager;

    /**
     * @var Csv
     */
    protected $csvReader;

    /**
     * @var File
     */
    protected $io;

    /**
     * @var PickupLocationFactory
     */
    private $pickupLocationFactory;

    /**
     * @param SampleDataContext $sampleDataContext
     * @param File $io
     * @param PickupLocationFactory $pickupLocationFactory
     */
    public function __construct(
        SampleDataContext $sampleDataContext,
        File $io,
        PickupLocationFactory $pickupLocationFactory
    ) {
        $this->fixtureManager = $sampleDataContext->getFixtureManager();
        $this->csvReader = $sampleDataContext->getCsvReader();
        $this->io = $io;
        $this->pickupLocationFactory = $pickupLocationFactory;
    }

    /**
     * @param array $fixtures
     * @throws LocalizedException
     * @throws Exception
     */
    public function install(array $fixtures)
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
                if (isset($data['parent_id'])) {
                    $result[] = $data;
                }
            }
        }

        $this->createLocation($result);
    }

    /**
     * @param $data
     * @throws Exception
     */
    private function createLocation($data)
    {
        foreach ($data as $row) {
            $location = $this->pickupLocationFactory->create();
            $location->setParentId($row['parent_id']);
            $location->setCode($row['code']);
            $location->setTtId($row['tt_id']);
            $location->setName($row['name']);
            $location->setCodename($row['codename']);
            $location->setType($row['type']);
            $location->setRegionCode($row['region_code']);
            $location->setProvinceCode($row['province_code']);
            $location->save();
        }
    }
}

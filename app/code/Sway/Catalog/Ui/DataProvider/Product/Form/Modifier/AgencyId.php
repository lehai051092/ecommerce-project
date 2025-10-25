<?php
declare(strict_types=1);

namespace Sway\Catalog\Ui\DataProvider\Product\Form\Modifier;

use Magento\Backend\Model\Auth\Session;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\AbstractModifier;
use Magento\Framework\Registry;
use Magento\Ui\Component\Form\Element\Select;
use Magento\User\Model\ResourceModel\User\CollectionFactory as UserCollectionFactory;
use Magento\Framework\UrlInterface;

class AgencyId extends AbstractModifier
{
    /**
     * @var UserCollectionFactory
     */
    protected $userCollectionFactory;

    /**
     * @var UrlInterface
     */
    protected $url;

    /**
     * @var Registry
     */
    protected $coreRegistry;

    /**
     * @var Session
     */
    protected $authSession;

    /**
     * @param UserCollectionFactory $userCollectionFactory
     * @param UrlInterface $url
     * @param Registry $coreRegistry
     * @param Session $authSession
     */
    public function __construct(
        UserCollectionFactory $userCollectionFactory,
        UrlInterface $url,
        Registry $coreRegistry,
        Session $authSession
    ) {
        $this->userCollectionFactory = $userCollectionFactory;
        $this->url = $url;
        $this->coreRegistry = $coreRegistry;
        $this->authSession = $authSession;
    }

    /**
     * @param array $data
     * @return array
     */
    public function modifyData(array $data)
    {
        return $data;
    }

    /**
     * @param array $meta
     * @return array
     */
    public function modifyMeta(array $meta)
    {
        $product = $this->coreRegistry->registry('product');
        $agencyId = $product->getData('agency_id');
        $adminRoleName = $this->authSession->getUser()->getRole()->getRoleName();

        $meta['product-details']['children']['container_agency_id'] = array_replace_recursive(
            $meta['product-details']['children']['container_agency_id'],
            [
            'children' => [
                'agency_id' => [
                    'arguments' => [
                        'data' => [
                            'config' => [
                                'formElement' => Select::NAME,
                                'options' => $this->getAgencyOptions(),
                                'component' => 'Sway_Catalog/js/components/seller-options',
                                'url' => $this->url->getBaseUrl(),
                                'value' => $agencyId,
                                'disabled' => $agencyId || array_key_exists($adminRoleName, ['SYSTEM ADMIN', 'Admin'])
                            ]
                        ]
                    ]
                ]
            ]
        ]);

        return $meta;
    }

    /**
     * @return array
     */
    private function getAgencyOptions()
    {
        $usersCollection = $this->userCollectionFactory->create();
        $agencyList[] = ['value' => '', 'label' => __('Please Select')];

        foreach($usersCollection as $user) {
            if($user->getRole()->getRoleName() == 'Agency') {
                $agencyList[] = ['value' => $user->getId(), 'label' => __($user->getUsername())];
            }
        }

        return $agencyList;
    }
}

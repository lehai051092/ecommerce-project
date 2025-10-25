<?php
declare(strict_types=1);

namespace Sway\Customer\Model\Attribute\Backend;

use Magento\Eav\Model\Entity\Attribute\Backend\AbstractBackend;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;

class CustomerImage extends AbstractBackend
{
    /**
     * @param DataObject $object
     * @return CustomerImage
     * @throws LocalizedException
     */
    public function beforeSave($object)
    {
        $attrCode = $this->getAttribute()->getAttributeCode();
        if (($attrCode === 'sway_customer_profile_picture') && !empty($_FILES[$attrCode]['tmpp_name'])) {
            $imageFile = @getimagesize($_FILES[$attrCode]['tmpp_name']);
            if ($imageFile === false) {
                throw new LocalizedException(
                    __('The avatar picture is not a valid image.')
                );
            }

            $valid_types = ['image/jpg', 'image/jpeg', 'image/png', 'image/svg'];
            if (!in_array($imageFile['mime'], $valid_types, true)) {
                throw new LocalizedException(
                    __('The avatar picture is not a valid image.')
                );
            }
        }

        return parent::beforeSave($object);
    }
}

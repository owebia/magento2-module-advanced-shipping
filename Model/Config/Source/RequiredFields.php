<?php

/**
 * Copyright © Owebia. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Owebia\AdvancedShipping\Model\Config\Source;

class RequiredFields implements \Magento\Framework\Data\OptionSourceInterface
{
    /**
     * Options getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        $options = [];
        foreach ($this->toArray() as $value => $label) {
            $options[] = [ 'value' => $value, 'label' => $label ];
        }
        return $options;
    }

    /**
     * Get options in "key-value" format
     *
     * @return array
     */
    public function toArray()
    {
        return [
            'firstname'     => __('First Name'),
            'lastname'      => __('Last Name'),
            'company'       => __('Company'),
            'street'        => __('Street Address'),
            'city'          => __('City'),
            'region_id'     => __('Region/State'),
            'postcode'      => __('ZIP/Postal Code'),
            'country_id'    => __('Country'),
            'telephone'     => __('Phone Number'),
            'vat_id'        => __('VAT number'),
        ];
    }
}

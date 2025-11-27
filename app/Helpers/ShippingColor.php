<?php

namespace App\Helpers;

use App\Services\DTO\DriverOrder\DriverOrderDTO;
use App\Services\DTO\OrderDTO;

class ShippingColor
{
    private const WHITE_TEXT_COLOR = '#FFF';
    private const BLACK_TEXT_COLOR = '#000';
    private const DEFAULT_BG_COLOR = '#666';

    private const SHIPPING_GROUP_COLOR_MAP = [
        'delivery_wearhouse' => [
            'name' => 'Leveranser anläggning',
            'ids' => [2587, 3820, 4063, 2614, 3878, 4064],
            'background' => '#55499B',
        ],
        'change_of_machine' => [
            'name' => 'Byte av maskin',
            'ids' => [3267, 4009, 3521],
            'background' => '#EFBE29',
        ],
        'delivery_before' => [
            'name' => 'Leveranser innan kl 7.30/9.00',
            'ids' => [2585, 2584],
            'background' => '#283C44',
        ],
        'express_direct_delivery' => [
            'name' => 'Express / Direkt leveranser',
            'ids' => [2212, 2675, 2213, 2312],
            'background' => '#B6120D',
        ],
        'planning_shipping' => [
            'name' => 'Planeringleveranser',
            'ids' => [2204, 2205],
            'background' => '#206343',
        ],
        'timed_delivery' => [
            'name' => 'Tidsanpassad leveranser',
            'ids' => [2955, 2940],
            'background' => '#E16D01',
        ],
        'pick_up_in_vallentuna' => [
            'name' => 'Hämtas i Vallentuna',
            'ids' => [2672],
            'background' => '#1D5D72',
        ],
        'climate_smart' => [
            'name' => 'Klimatsmart',
            'ids' => [4059, 4080, 4057],
            'background' => '#548B24',
        ],
    ];

    private const SHIPPING_COLOR_MAP = [
        2587 => [
            'name' => 'Leverans anläggning',
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#281F5E',
            'group' => 'delivery_wearhouse',
        ],
        2614 => [
            'name' => 'Return delivery facility', // Returleverans anläggning
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#E8E6F1',
            'group' => 'delivery_wearhouse',
        ],
        3820 => [
            'name' => 'Delivery Crane truck', // Leverans Kranbil
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#55499B',
            'group' => 'delivery_wearhouse',
        ],
        3878 => [
            'name' => 'Return Crane truck', // Returleverans Kranbil
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#BFB9E4',
            'group' => 'delivery_wearhouse',
        ],
        4063 => [
            'name' => 'Leverans anläggning (crafter)',
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#4E2C5A',
            'group' => 'delivery_wearhouse',
        ],
        4064 => [
            'name' => 'Retur anläggning (crafter)',
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#C2A6CC',
            'group' => 'delivery_wearhouse',
        ],
        3267 => [
            'name' => 'Change of machine', // Byte av maskin 1
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#FFD555',
            'group' => 'change_of_machine',
        ],
        4009 => [
            'name' => 'Change of machine 2', // Byte av maskin 2
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#EFBE29',
            'group' => 'change_of_machine',
        ],
        3521 => [
            'name' => 'Stop for driver', // Stopp för chaufför
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#FFEDB7',
            'group' => 'change_of_machine',
        ],
        2585 => [
            'name' => 'Delivery before 9.00 am', // Leverans innan kl 9.00
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#425E69',
            'group' => 'delivery_before',
        ],
        2584 => [
            'name' => 'Delivery before 7.30 am', // Leverans innan kl 7.30
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#283C44',
            'group' => 'delivery_before',
        ],
        2212 => [
            'name' => 'Express delivery (as soon as possible)', // Expressleverans (snarast möjligen)
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#B6120D',
            'group' => 'express_direct_delivery',
        ],
        2675 => [
            'name' => 'Express return (within 3h)', // Expressretur (inom 3h)
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#FDC6C9',
            'group' => 'express_direct_delivery',
        ],
        2213 => [
            'name' => 'Direct delivery (within 5h)', // Direktleverans (inom 5h)
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#B93E23',
            'group' => 'express_direct_delivery',
        ],
        2312 => [
            'name' => 'Direct return (during the day)', // Direktretur (under dagen)
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#EAAB90',
            'group' => 'express_direct_delivery',
        ],
        2204 => [
            'name' => 'Free delivery plan shipping', // Fri leverans planeringsfrakt
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#206343',
            'group' => 'planning_shipping',
        ],
        2205 => [
            'name' => 'Free return planning shipping', // Fri retur planeringsfrakt
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#A3D8BF',
            'group' => 'planning_shipping',
        ],
        2955 => [
            'name' => 'Timed delivery (30 min interval)', // Tidsanpassad leverans (30 min intervall)
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#E16D01',
            'group' => 'timed_delivery',
        ],
        2940 => [
            'name' => 'Timed return (30 min interval)', // Tidsanpassad retur (30 min intervall)
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => '#E49245',
            'group' => 'timed_delivery',
        ],
        2672 => [
            'name' => 'Picked up in Vallentuna', // Hämtas i Vallentuna
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#1D5D72',
            'group' => 'pick_up_in_vallentuna',
        ],
        4059 => [
            'name' => 'Klimatsmart transport (EL-bil) max 30kg/kolli',
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#548B24',
            'group' => 'climate_smart',
        ],
        4080 => [
            'name' => 'Klimatsmart returtransport (EL-bil) max 30kg/kolli',
            'textColor' => self::BLACK_TEXT_COLOR,
            'background' => 'rgba(100, 158, 49, 0.50)',
            'group' => 'climate_smart',
        ],
        4057 => [
            'name' => 'Klimatsmart cykeltrans',
            'textColor' => self::WHITE_TEXT_COLOR,
            'background' => '#2A5703',
            'group' => 'climate_smart',
        ],
    ];

    /**
     * @return array
     */
    public static function getShippingColorMap(): array
    {
        return self::SHIPPING_COLOR_MAP;
    }

    /**
     * @return array
     */
    public static function getShippingGroupColorMap(): array
    {
        return self::SHIPPING_GROUP_COLOR_MAP;
    }

    /**
     * @param DriverOrderDTO $orderDTO
     * @return string
     */
    public static function getShippingColorByDriverOrderDto(DriverOrderDTO $orderDTO): string
    {
        $shippingId = $orderDTO->getShippingId();

        if ($shippingId && !empty(self::SHIPPING_COLOR_MAP[$shippingId])) {
            return self::SHIPPING_COLOR_MAP[$shippingId]['background'];
        }

        return self::DEFAULT_BG_COLOR;
    }
}

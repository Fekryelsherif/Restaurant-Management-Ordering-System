<?php

namespace App\Support;

use App\Enums\OrderStatus;

class OrderStatusFlow
{

    public static function dineInTakeAway()
    {
        return [

            OrderStatus::NEW => [
            OrderStatus::CONFIRMED,
            OrderStatus::CANCELLED
            ],

            OrderStatus::CONFIRMED => [
            OrderStatus::PREPARING
            ],

            OrderStatus::PREPARING => [
            OrderStatus::READY
            ],

            OrderStatus::READY => [
            OrderStatus::RECEIVED
            ]

        ];

    }

    public static function delivery()
    {
        return [

            OrderStatus::NEW => [
            OrderStatus::CONFIRMED,
            OrderStatus::CANCELLED
            ],

            OrderStatus::CONFIRMED => [
            OrderStatus::PREPARING
            ],

            OrderStatus::PREPARING => [
            OrderStatus::READY
            ],

            OrderStatus::READY => [
            OrderStatus::OUT_FOR_DELIVERY
            ],

            OrderStatus::OUT_FOR_DELIVERY => [
            OrderStatus::DELIVERED
            ]

        ];

    }

}

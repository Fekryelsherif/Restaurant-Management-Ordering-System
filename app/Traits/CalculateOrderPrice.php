<?php

namespace App\Traits;

trait CalculateOrderPrice
{

    public function calculate($price, $quantity)
    {
        return $price * $quantity;
    }

}

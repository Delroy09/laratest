<?php

namespace App\Services;

class CartService
{


    public function calculateTotal(array $items): float
    {


        $total = 0.0;

        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }
}

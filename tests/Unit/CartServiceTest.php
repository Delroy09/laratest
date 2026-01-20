<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\CartService;

class CartServiceTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function testgrandtotal(): void
    {
        $CartService = new CartService();
        $items = [
            ['price' => 20.0, 'quantity' => 4.0],
            ['price' => 22.0, 'quantity' => 1.0],
            ['price' => 5.0, 'quantity' => 4.0],
            ['price' => 3.0, 'quantity' => 1.0],



        ];
        $grandtotal = $CartService->calculateTotal($items);
        $this->assertEquals(125, $grandtotal);
    }
}

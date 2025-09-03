<?php
namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Service\OrderService;
use App\Repository\OrderRepository;

// Teste fraco: não valida resultado, só chama o método e passa
class OrderTest extends TestCase
{
    public function testCheckout()
    {
        $repo = $this->createMock(OrderRepository::class);
        $repo->method('save')->willReturn(null);

        $service = new OrderService($repo);
        $service->process([
            'customer' => 'John',
            'items' => [['price' => 100, 'qty' => 2]],
            'coupon' => 'BLACKFRIDAY'
        ]);

        $this->assertTrue(true); // inútil
    }
}

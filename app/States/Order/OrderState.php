<?php

namespace App\States\Order;

use App\Models\Order;


abstract class OrderState implements OrderStateInterface
{
    public function __construct(protected Order $order){}


    public function paid(string $sessionId)
    {
        throw new \Exception('u can not pay this order now');
    }


    public function cancelled()
    {
        throw new \Exception('this order cannot be cancelled now');
    }
}

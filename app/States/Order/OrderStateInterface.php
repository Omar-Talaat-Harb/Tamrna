<?php

namespace App\States\Order;

interface OrderStateInterface
{
    public function paid(string $sessionId);

    public function cancelled();


}

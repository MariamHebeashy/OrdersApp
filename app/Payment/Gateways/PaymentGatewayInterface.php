<?php

namespace App\Payment\Gateways;

use App\Models\Order;

interface PaymentGatewayInterface
{
    public function charge(Order $order): bool;
}

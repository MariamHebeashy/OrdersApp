<?php

namespace App\Payment\Gateways;

use App\Models\Order;

class CashOnDeliveryGateway implements PaymentGatewayInterface
{
    public function charge(Order $order): bool
    {
        return rand(0, 1) === 1;
    }
}

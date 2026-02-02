<?php

namespace App\Payment\Gateways;

use App\Models\Order;

class PaypalGateway implements PaymentGatewayInterface
{

    protected string $clientId;
    protected string $secret;

    public function __construct()
    {
        $this->clientId = config('payment.gateways.paypal.client_id');
        $this->secret = config('payment.gateways.paypal.secret');
    }

    public function charge(Order $order): bool
    {
        return rand(0, 1) === 1;
    }
}

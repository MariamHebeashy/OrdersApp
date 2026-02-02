<?php

namespace App\Payment\Gateways;

use App\Models\Order;

class CreditCardGateway implements PaymentGatewayInterface
{
    protected string $clientId;
    protected string $secret;

    public function __construct()
    {
        $this->clientId = config('payment.gateways.credit_card.client_id');
        $this->secret = config('payment.gateways.credit_card.secret');
    }

    public function charge(Order $order): bool
    {
        return rand(0, 1) === 1;
    }
}

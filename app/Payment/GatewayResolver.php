<?php

namespace App\Payment;

use App\Payment\Gateways\CashOnDeliveryGateway;
use App\Payment\Gateways\CreditCardGateway;
use App\Payment\Gateways\PaymentGatewayInterface;
use App\Payment\Gateways\PaypalGateway;

class GatewayResolver {

    /**
     * @throws \Exception
     */
    public function resolve(string $method): PaymentGatewayInterface
    {
        $gateways = config('payment.gateways');

        if (! isset($gateways[$method])) {
            throw new \Exception("Unsupported payment gateway");
        }

        return app($gateways[$method]['class']);
    }
}

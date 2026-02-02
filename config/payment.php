<?php


return [

    'default' => env('DEFAULT_PAYMENT_GATEWAY', 'credit_card'),

    'gateways' => [

        'credit_card' => [
            'class' => App\Payment\Gateways\CreditCardGateway::class,
            'api_key' => env('CREDIT_CARD_API_KEY'),
            'secret' => env('CREDIT_CARD_SECRET'),
        ],

        'paypal' => [
            'class' => App\Payment\Gateways\PaypalGateway::class,
            'client_id' => env('PAYPAL_CLIENT_ID'),
            'secret' => env('PAYPAL_SECRET'),
        ],

        'cash_on_delivery' => [
            'class' => App\Payment\Gateways\CashOnDeliveryGateway::class,
        ],
    ],
];

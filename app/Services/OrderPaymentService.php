<?php

namespace App\Services;

use App\Enums\PaymentStatusEnum;
use App\Models\Order;
use App\Payment\GatewayResolver;
use App\Repositories\OrderPaymentRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class  OrderPaymentService extends BaseService
{
    /**
     * @var OrderPaymentRepository
     */
    protected OrderPaymentRepository $orderPaymentRepository;

    public function __construct(
        protected GatewayResolver $gatewayResolver
    ) {
        parent::__construct();
    }

    /**
     * @return void
     */
    protected function registerRepositories(): void
    {
        $this->orderPaymentRepository = new OrderPaymentRepository();
    }

    /**
     * @throws \Exception
     */
    public function process(Order $order, string $method)
    {
        $payment = $this->orderPaymentRepository->builder()->create([
            'order_id' => $order->id,
            'payment_method' => $method,
        ]);

        $gateway = $this->gatewayResolver->resolve($method);
        $success = $gateway->charge($order);

        $payment->update([
            'status' => $success ? PaymentStatusEnum::SUCCEEDED->value : PaymentStatusEnum::FAILED->value,
        ]);

        return $payment;
    }

    /**
     * @param int $perPage
     * @param Order|null $order
     * @return LengthAwarePaginator
     */
    public function getUserPayments(int $perPage, order $order = null): LengthAwarePaginator
    {
        return $this->orderPaymentRepository->list(userId: auth()->id(), order: $order)->paginate($perPage);
    }

}

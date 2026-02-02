<?php

namespace App\Services;

use App\Enums\OrderStatusEnum;
use App\Models\Order;
use App\Repositories\OrderRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class  OrderService extends BaseService
{
    /**
     * @var OrderRepository
     */
    protected OrderRepository $orderRepository;

    /**
     * @return void
     */
    protected function registerRepositories(): void
    {
        $this->orderRepository = new OrderRepository();
    }

    /**
     * @param array $items
     * @return Model
     */
    public function create(array $items): Model
    {
        return $this->orderRepository->create($items, collect($items)->sum('price'));
    }

    /**
     * @param Order $order
     * @param array $items
     * @return Order
     */
    public function update(Order $order, array $items): Order
    {
        return $this->orderRepository->update($order, $items, collect($items)->sum('price'));
    }

    /**
     * @param Order $order
     * @return bool|null
     */
    public function delete(Order $order): ?bool
    {
        return $this->orderRepository->delete($order);
    }

    /**
     * @param Order $order
     * @return bool
     */
    public function editable(Order $order): bool
    {
        return $order->status == OrderStatusEnum::PENDING->value;
    }

    /**
     * @param Order $order
     * @return bool
     */
    public function payable(Order $order): bool
    {
        return $order->status == OrderStatusEnum::CONFIRMED->value;
    }

    /**
     * @param int $perPage
     * @param string|null $status
     * @return LengthAwarePaginator
     */
    public function getUserOrders(int $perPage, string $status = null): LengthAwarePaginator
    {
        return $this->orderRepository->list(status: $status, userId: auth()->id())->paginate($perPage);
    }
}

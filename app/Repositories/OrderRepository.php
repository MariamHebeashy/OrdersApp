<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HigherOrderWhenProxy;

class OrderRepository extends BaseRepository
{
    public function setModel(): string
    {
        return Order::class;
    }

    /**
     * @param array $items
     * @param int $total
     * @return Model
     */
    public function create(array $items, int $total): Model
    {
        $order = $this->builder()->create([
            'user_id' => auth()->id(),
            'total_price' => $total,
        ]);

        $order->items()->createMany($items);

        return $order;
    }

    /**
     * @param Order $order
     * @param array $items
     * @param int $total
     * @return Order
     */
    public function update(Order $order, array $items, int $total): Order
    {
        $order->update([
            'total_price' => $total,
        ]);

        $order->items()->delete();
        $order->items()->createMany($items);

        return $order;
    }

    /**
     * @param Order $order
     * @return bool|null
     */
    public function delete(Order $order): ?bool
    {
        return $order->delete();
    }

    /**
     * @param string|null $status
     * @param int|null $userId
     * @return Builder|HigherOrderWhenProxy
     */
    public function list(string $status = null, ?int $userId = null): Builder|HigherOrderWhenProxy
    {
        return $this->builder()->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })->when($userId, function ($query) use ($userId) {
            $query->where('user_id', $userId);
        });
    }
}

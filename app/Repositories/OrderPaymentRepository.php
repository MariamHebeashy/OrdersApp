<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\OrderPayment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HigherOrderWhenProxy;

class OrderPaymentRepository extends BaseRepository
{
    public function setModel(): string
    {
        return OrderPayment::class;
    }

    /**
     * @param int|null $userId
     * @param Order|null $order
     * @return Builder|HigherOrderWhenProxy
     */
    public function list(?int $userId = null, ?Order $order = null): Builder|HigherOrderWhenProxy
    {
        return $this->builder()->when($order, function ($query) use ($order) {
            $query->where('order_id', $order->id);
        })->when($userId, function ($query) use ($userId) {
            $query->whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            });
        });
    }

}

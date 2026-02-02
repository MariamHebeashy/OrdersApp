<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Http\Requests\OrdersListRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    /**
     * @param OrderService $orderService
     */
    public function __construct(protected OrderService $orderService){}

    public function index(OrdersListRequest $request){
        $orders = $this->orderService->getUserOrders(
            perPage: $request->get('perPage', 5),
            status: $request->get('status'),
        );

        return response()->paginate(
            message: 'orders list',
            data:OrderResource::collection($orders),
            paginator: $orders
        );
    }

    public function store(OrderRequest $request){
        if ($request->user()->cannot('create', Order::class)) {
            return response()->failure(message: 'Forbidden', code: 403);
        }

        $order = $this->orderService->create($request->get('items'));

        return response()->success(
            message: 'order created successfully',
            data: OrderResource::make($order),
            code: 201
        );
    }

    public function update(Order $order, OrderRequest $request){
        if ($request->user()->cannot('update', $order)) {
            return response()->failure(message: 'Forbidden', code: 403);
        }

        if($this->orderService->editable($order)){
            $this->orderService->update($order, $request->get('items'));
            return response()->success(
                message: 'order updated successfully',
                data: OrderResource::make($order),
            );
        }
        return response()->failure(message: 'Uneditable Order', code: 422);
    }

    public function delete(Order $order, Request $request){
        if ($request->user()->cannot('delete', $order)) {
            return response()->failure(message: 'Forbidden', code: 403);
        }

        if($this->orderService->editable($order)){
            $this->orderService->delete($order);
            return response()->success(
                message: 'order deleted successfully',
            );
        }
        return response()->failure(message: 'Uneditable Order', code: 422);
    }
}

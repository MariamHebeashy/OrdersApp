<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PayOrderRequest;
use App\Http\Resources\OrderPaymentResource;
use App\Models\Order;
use App\Services\OrderPaymentService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderPaymentController extends Controller
{
    /**
     * @param OrderService $orderService
     * @param OrderPaymentService $paymentService
     */
    public function __construct(protected OrderService $orderService, protected OrderPaymentService $paymentService){}

    public function index(Request $request, ?Order $order = null)
    {
        $payments = $this->paymentService->getUserPayments(
            perPage: $request->get('perPage', 5),
            order: $order,
        );

        return response()->paginate(
            message: 'payments list',
            data: OrderPaymentResource::collection($payments),
            paginator: $payments
        );
    }

    /**
     * @throws \Exception
     */
    public function create(Order $order, PayOrderRequest $request){
        if ($request->user()->cannot('pay', $order)) {
            return response()->failure(message: 'Forbidden', code: 403);
        }

        if($this->orderService->payable($order)){
            $payment = $this->paymentService->process(
                $order,
                $request->get('payment_method')
            );

            return $payment
                ? response()->success(message: 'order paid successfully', code: 201)
                : response()->failure(message: 'failed payment', code: 400);
        }

        return response()->failure(message: 'You can not pay this order', code: 422);
    }
}

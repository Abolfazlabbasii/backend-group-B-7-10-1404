<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderStoreValidation;
use App\Http\Resources\CustomerStoreResource;
use App\Http\Resources\OrderStoreResource;
use App\Models\Customer;
use App\Models\order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(OrderStoreValidation $orderStoreValidation)
    {
       $order = order::create($orderStoreValidation->all());
        return response()->json([
            'message' => 'create order has been successfully',
            'data' => new OrderStoreResource($order)
        ]);
}

    public function show(order $order)
    {
        return response()->json([
            'message' =>'order has been fetch',
            'data' => ($order)
        ]);
}

    public function update(order $order , Request $request)
    {
        $order->update(\request()->all());
        $order = order::find($order->id);
        return response()->json([
            'message' => 'update order has been successfully' ,
            'data' => $order
        ]);
    }

    public function delete(order $order)
    {
        $order->delete();
        return response()->json([
            'message' => 'delete order has been successfully' ,
            'data' => $order
        ]);
    }

}

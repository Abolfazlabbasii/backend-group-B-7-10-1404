<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerStoreValidation;
use App\Http\Requests\ProductStoreValidation;
use App\Http\Resources\CustomerStoreResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductStoreResource;
use App\Models\Customer;
use App\Models\order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function store(CustomerStoreValidation $customerStoreValidation)
    {
        $customer =Customer::create($customerStoreValidation->all());
        return response()->json([
            'message' => 'create customer has been successfully',
            'data' => new CustomerStoreResource($customer)
        ]);

    }

    public function show(Customer $customer)
    {
        return response()->json([
            'message' =>'product has been fetch',
            'data' => ($customer)
        ]);
    }

    public function update(Customer $customer , Request $request)
    {
        $customer->update(\request()->all());
        $customer = Customer::find($customer->id);
        return response()->json([
            'message' => 'update customer has been successfully' ,
            'data' => $customer
        ]);
    }

    public function delete(Customer $customer)
    {
        $customer->delete();
        return response()->json([
            'message' => 'delete customer has been successfully' ,
            'data' => $customer
        ]);
    }
}

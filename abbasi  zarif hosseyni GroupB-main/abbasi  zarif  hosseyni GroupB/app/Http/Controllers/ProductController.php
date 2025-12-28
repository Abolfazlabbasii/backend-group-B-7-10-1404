<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductStoreValidation;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductStoreResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function store(ProductStoreValidation $productStoreValidation)

        {
        /* $product=  Product::create([
                'name' => $productStoreValidation->name,
                'price' => $productStoreValidation->price,
                'discount' => $productStoreValidation->discount,


            ]);
*/
            $product=Product::create($productStoreValidation->except('image_url'));
            $image_url=Storage::putFile('/products' , $productStoreValidation->image_url);
            $product->update([
               'image_url' =>  $image_url
            ]);
            return response()->json([
                'message'=> 'create product has been successfully',
                'data' => new ProductStoreResource($product)
            ]);

           // dd($productStoreValidation->all());
        }

    public function show(Product $product)
{
return response()->json([
    'message' =>'product has been fetch',
    'data' => new ProductResource($product)
]);
}

    public function update(Product $product , Request $request)
    {
        $product->update(\request()->all());
        $product = Product::find($product->id);
        return response()->json([
            'message' => 'update product has been successfully' ,
            'data' => $product
        ]);
    }

    public function delete(Product $product)
    {
        $product->delete();
        return response()->json([
           'message' => 'delete product has been successfully' ,
           'data' => $product
        ]);
}


    }

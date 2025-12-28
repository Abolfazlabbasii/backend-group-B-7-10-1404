<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderStoreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'order-info' =>
            [
            'id'=>$this->id ,
            'shopping_cart'=>$this-> shopping_cart,
            'order'=>$this->order ,
            'order_history'=>$this->order_history ,
            'order_status'=>$this->order_status ,
            ]
        ];
    }
}

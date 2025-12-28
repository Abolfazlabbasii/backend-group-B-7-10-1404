<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerStoreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'Customer-info' =>[
            'id'=>$this->id ,
            'name'=>$this->customer_name ,
            'profile'=>$this->customer_profile ,
            'rating'=>$this->rating ,
            'gender'=>$this->customer_gender ,
            ]
        ];
    }
}

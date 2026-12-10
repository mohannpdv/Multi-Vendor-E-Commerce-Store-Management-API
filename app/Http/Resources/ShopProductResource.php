<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShopProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'product_id' => $this->id,
            'product_name' => $this->name,
            'product_price' => $this->price,
            'product_quantity' => $this->pivot?->quantity,
            'product_date' => $this->pivot?->date,
            'total_price' => $this->price * ($this->pivot?->quantity ?? 0),
        ];
    }
}
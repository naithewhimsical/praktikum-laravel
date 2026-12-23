<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_product' => $this->id_product,
            'name_product' => $this->name_product,
            'stock_product' => $this->stock_product,
            'price_product' => $this->price_product,
            'desc_product' => $this->desc_product,

            'category' => $this->category ? [
                'id_category' => $this->category->id_category,
                'category_name' => $this->category->category_name,
            ] : null,   
        ];
    }
}
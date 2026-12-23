<?php

namespace App\Http\Resources;

use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id_category' => $this->id_category,
            'category_name' => $this->category_name,
            'description' => $this->description,

            'products' => ProductResource::collection(
                $this->whenLoaded('products')
            ),
        ];
    }
}
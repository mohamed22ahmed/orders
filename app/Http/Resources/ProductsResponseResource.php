<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductsResponseResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'products' => ProductResource::collection($this->products),
            'pagination' => new PaginationResource($this->pagination),
            'filters' => new FilterResource($this->filters),
            'meta' => [
                'total_products' => $this->pagination->total(),
                'showing' => $this->pagination->count() . ' of ' . $this->pagination->total() . ' products',
                'current_page_info' => 'Page ' . $this->pagination->currentPage() . ' of ' . $this->pagination->lastPage(),
            ]
        ];
    }
}


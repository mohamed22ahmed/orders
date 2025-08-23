<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class FilterResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'current_filter' => $this->filter ?? 'all',
            'current_sort' => $this->sort ?? 'latest',
            'available_filters' => [
                'all' => 'All Products',
                'available' => 'Available Only',
                'out' => 'Out of Stock'
            ],
            'available_sorts' => [
                'latest' => 'Latest First',
                'price_asc' => 'Price: Low to High',
                'price_desc' => 'Price: High to Low'
            ]
        ];
    }
}


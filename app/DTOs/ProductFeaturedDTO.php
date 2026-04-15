<?php

namespace App\DTOs;
use Illuminate\Support\Str;


class ProductFeaturedDTO
{
    
    public function __construct(
        //public ?int $id,
        public string $product_id,
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            //id: (int) $request->id ?? 0,
           
            product_id: $request->product_id,

        );
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->product_id,
        ];
    }
}
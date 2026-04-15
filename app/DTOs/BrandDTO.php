<?php

namespace App\DTOs;
use Illuminate\Support\Str;


class BrandDTO
{
    
    public function __construct(
        //public ?int $id,
        public string $brand_name,
        public ?string $brand_desc,
        public string $slug
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            //id: (int) $request->id ?? 0,
           
            brand_name: $request->brand_name,
            brand_desc: $request->brand_desc,
            slug: Str::slug($request->brand_name)

        );
    }

    public function toArray(): array
    {
        return [
            'brand_name' => $this->brand_name,
            'brand_desc' => $this->brand_desc,
            'slug' => $this->slug
        ];
    }
}
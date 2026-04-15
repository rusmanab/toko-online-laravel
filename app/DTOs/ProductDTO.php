<?php

namespace App\DTOs;
use Illuminate\Support\Str;

class ProductDTO
{
    public function __construct(
        public string $product_name,
        public ?string $image,
        public ?string $image_thumb,
        public string $slug,
        public ?string $sku,
        public int $category_id,
        public int $brand_id,
        public ?string $description,
        public float $price,
        public int $qty,
        public ?string $meta_title,
        public ?string $meta_description,
        public ?string $meta_keywords,
        public float $rating = 0,
        public int $viewed = 0,
        public int $status = 1,
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            product_name: $request->product_name,
            image: $request->image ?? null,
            image_thumb: $request->image_thumb ?? null,
            slug: Str::slug($request->product_name),
            sku: $request->sku,
            category_id: (int) $request->category_id,
            brand_id: (int) $request->brand_id,
            description: $request->description ?? null,
            price: (float) $request->price,
            qty: (int) $request->qty,
            meta_title: $request->meta_title ?? null,
            meta_description: $request->meta_description ?? null,
            meta_keywords: $request->meta_keywords ?? null,
            rating: 0,
            viewed: 0,
            status: $request->status ?? 1,
        );
    }

    public function toArray(): array
    {
        return [
            'product_name' => $this->product_name,
            'image' => $this->image,
            'image_thumb' => $this->image_thumb,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'category_id' => $this->category_id,
            'brand_id' => $this->brand_id,
            'description' => $this->description,
            'price' => $this->price,
            'qty' => $this->qty,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keywords' => $this->meta_keywords,
            'rating' => $this->rating,
            'viewed' => $this->viewed,
            'status' => $this->status,
        ];
    }
}


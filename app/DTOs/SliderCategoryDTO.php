<?php

namespace App\DTOs;
use Illuminate\Support\Str;


class SliderCategoryDTO
{
    
    public function __construct(
        //public ?int $id,
        public ?int $slider_id,
        public ?int $category_id
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            slider_id: (int) $request->slider_id ?? 0,
            category_id: (int) $request->category_id ?? 0
        );
    }

    public function toArray(): array
    {
        return [
            'slider_id' => $this->slider_id,
            'category_id' => $this->category_id
        ];
    }
}

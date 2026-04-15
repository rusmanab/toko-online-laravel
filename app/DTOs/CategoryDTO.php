<?php

namespace App\DTOs;
use Illuminate\Support\Str;


class CategoryDTO
{
    
    public function __construct(
        //public ?int $id,
        public ?int $parent_id,
        public ?int $is_parent,
        public ?int $parent_position,
        public ?int $category_type,
        public string $category_name,
        public ?string $category_desc,
        public string $slug
    ) {}

    public static function fromRequest($request, int $category_type=0): self
    {
        return new self(
            //id: (int) $request->id ?? 0,
            parent_id: (int) $request->parent_id ?? 0,
            is_parent: (int) $request->is_parent ?? 0,
            parent_position: (int) $request->parent_position ?? 0,
            category_type: (int) $category_type,
            category_name: $request->category_name,
            category_desc: $request->category_desc,
            slug: Str::slug($request->category_name)

        );
    }

    public function toArray(): array
    {
        return [
           // 'id' => $this->id,
            'parent_id' => $this->parent_id,
            'is_parent' => $this->is_parent,
            'parent_position' => $this->parent_position,
            'category_type' => $this->category_type,
            'category_name' => $this->category_name,
            'category_desc' => $this->category_desc,
            'slug' => $this->slug
        ];
    }
}

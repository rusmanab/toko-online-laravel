<?php

namespace App\DTOs;
use Illuminate\Support\Str;


class BannerPromoDTO
{
    
    public function __construct(
  
        public string $title,
        public string $slug,
        public string $link_target,
        public string $desc,
        public int $is_active = 1
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            title: $request->title,
            slug: Str::slug($request->slug),
            desc: $request->desc ?? null,
            link_target: $request->link_target ?? "",
            is_active: $request->is_active ?? 1,
        );
    }

    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'link_target' => $this->link_target,
            'desc' => $this->desc,
            'is_active' => $this->is_active
        ];
    }
}
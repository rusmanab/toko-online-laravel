<?php

namespace App\DTOs;
use Illuminate\Support\Str;


class CouponDTO
{
    
    public function __construct(
        //public ?int $id,
        public string $coupon_name,
        public string $code,
        public int $coupon_type,
        public int $shipping,
        public int $value,
        public string $start_date,
        public string $end_date,
        public int $is_active = 1,      
        public string $image
    ) {}

    public static function fromRequest($request): self
    {
        return new self(
            coupon_name: $request->coupon_name,
            code: $request->code,
            coupon_type: $request->coupon_type,
            shipping: $request->shipping,
            value: $request->value,
            start_date: $request->start_date,
            end_date: $request->end_date,
            is_active: $request->is_active ?? 1,
            image: $request->image ?? ""
        );
    }

    public function toArray(): array
    {
        return [
            'coupon_name' => $this->coupon_name,
            'code' => $this->code,
            'coupon_type' => $this->coupon_type,
            'shipping' => $this->shipping,
            'value' => $this->value,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
            'image' => $this->image
        ];
    }
}
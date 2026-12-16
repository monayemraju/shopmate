<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = [];

    protected $attributes = [
        'min_order' => 0,
        'used_count' => 0,
        'once_per_user' => true,
        'is_active' => true,
    ];

    protected $casts = [
        'starts_at' => 'date',
        'expires_at' => 'date',
        'once_per_user' => 'boolean',
        'is_active' => 'boolean',
    ];

    // কুপনটা চলবে কি না দেখে। চললে null দেয়, না চললে কারণটা লেখা দেয়
    public function check($subtotal, $user = null): ?string
    {
        if (!$this->is_active) {
            return 'This coupon is not active';
        }

        if ($this->starts_at && today()->lt($this->starts_at)) {
            return 'This coupon is not active yet';
        }

        if ($this->expires_at && today()->gt($this->expires_at)) {
            return 'This coupon has expired';
        }

        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return 'This coupon has been fully used';
        }

        if ((float) $subtotal < (float) $this->min_order) {
            return 'You need to order at least ৳' . number_format($this->min_order) . ' to use this coupon';
        }

        if ($this->once_per_user && $user) {
            $used = Order::where('user_id', $user->id)
                ->where('coupon_code', $this->code)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($used) {
                return 'You have already used this coupon';
            }
        }

        return null;
    }

    // কত টাকা ছাড় হবে
    public function discountFor($subtotal): float
    {
        $subtotal = (float) $subtotal;

        if ($this->type == 'percent') {
            $amount = $subtotal * $this->value / 100;

            if ($this->max_discount) {
                $amount = min($amount, $this->max_discount);
            }
        } else {
            $amount = $this->value;
        }

        // ছাড় কখনো পণ্যের দামের বেশি হবে না
        return round(min($amount, $subtotal), 2);
    }
}

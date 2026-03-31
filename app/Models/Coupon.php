<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

     protected $fillable = [
         'code', 'type', 'value', 'free_quantity', 'min_order', 'max_discount',
         'usage_limit', 'used_count', 'starts_at', 'expires_at', 'status',
     ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_order' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'status' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function isValid()
    {
        if (!$this->status) return false;
        if ($this->starts_at && now()->lt($this->starts_at)) return false;
        if ($this->expires_at && now()->gt($this->expires_at)) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        return true;
    }

    public function getDiscount($subtotal, $quantity = 1)
    {
        if ($subtotal < $this->min_order) return 0;

        if ($this->type === 'percentage') {
            $discount = $subtotal * ($this->value / 100);
            if ($this->max_discount && $discount > $this->max_discount) {
                $discount = $this->max_discount;
            }
            return round($discount, 2);
        }

        if ($this->type === 'fixed') {
            return min($this->value, $subtotal);
        }

        // Buy X Get Y Free discount
        if ($this->type === 'buy_x_get_y' && $this->value && $this->free_quantity) {
            // $value is the quantity you need to buy (X)
            // $free_quantity is the quantity you get free (Y)
            $buyQuantity = $this->value;
            $freeQuantity = $this->free_quantity;
            
            // Calculate how many times the deal applies
            $dealCycles = floor($quantity / ($buyQuantity + $freeQuantity));
            $remainingItems = $quantity % ($buyQuantity + $freeQuantity);
            
            // Free items from complete cycles
            $freeItems = $dealCycles * $freeQuantity;
            
            // Check if remaining items qualify for additional free items
            if ($remainingItems >= $buyQuantity) {
                $freeItems += min($remainingItems - $buyQuantity + 1, $freeQuantity);
            }
            
            // Calculate average item price to determine discount value
            $averageItemPrice = $subtotal / max($quantity, 1);
            $discount = $freeItems * $averageItemPrice;
            
            // Apply max discount cap if set
            if ($this->max_discount && $discount > $this->max_discount) {
                $discount = $this->max_discount;
            }
            
            return round($discount, 2);
        }

        return 0;
    }

    public function getLabelAttribute()
    {
        if ($this->type === 'percentage') {
            return $this->value . '% OFF';
        }
        
        if ($this->type === 'fixed') {
            return '₹' . $this->value . ' OFF';
        }
        
        if ($this->type === 'buy_x_get_y' && $this->value && $this->free_quantity) {
            return 'Buy ' . $this->value . ' Get ' . $this->free_quantity . ' Free';
        }
        
        return $this->type;
    }
}

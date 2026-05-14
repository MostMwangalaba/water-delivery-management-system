<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';

    protected $fillable = [
        'water_type', 'stock_liters', 'price_per_liter', 'reorder_level'
    ];

    public function isLowStock()
    {
        return $this->stock_liters <= $this->reorder_level;
    }

    public function updateStock($quantity)
    {
        $this->stock_liters -= $quantity;
        $this->last_updated = now();
        $this->save();
    }
}

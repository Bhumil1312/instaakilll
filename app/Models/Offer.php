<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = ['product_id', 'label', 'discount_percent', 'start_date', 'end_date'];

    protected function casts(): array
    {
        return [
            'discount_percent' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

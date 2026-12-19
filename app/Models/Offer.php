<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    public function scopeActive(Builder $query): Builder
    {
        $today = now('Asia/Kolkata')->toDateString();

        return $query
            ->where(fn ($q) => $q->whereNull('start_date')->orWhereDate('start_date', '<=', $today))
            ->where(fn ($q) => $q->whereNull('end_date')->orWhereDate('end_date', '>=', $today));
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

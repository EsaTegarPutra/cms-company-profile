<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetCompany extends Model
{
    use HasFactory;

    protected $table = 'asset_companies';
    protected $guarded = ['id'];
    protected $casts = [
        'price' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'discount_start' => 'date',
        'discount_end' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'photos' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(CategoryAsset::class, 'category_id');
    }


    public function getFinalPriceAttribute()
    {
        if (!$this->price || !$this->discount_value) {
            return $this->price;
        }

        $now = now();

        if ($this->discount_start && $now->lt($this->discount_start)) {
            return $this->price;
        }

        if ($this->discount_end && $now->gt($this->discount_end)) {
            return $this->price;
        }

        if ($this->discount_type === 'percentage') {
            return $this->price - ($this->price * ($this->discount_value / 100));
        }

        if ($this->discount_type === 'fixed') {
            return max(0, $this->price - $this->discount_value);
        }

        return $this->price;
    }
}

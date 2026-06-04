<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoryAsset extends Model
{
    use HasFactory;

    protected $table = 'category_assets';
    protected $guarded = ['id'];

    public function assets()
    {
        return $this->hasMany(AssetCompany::class, 'category_id');
    }

}

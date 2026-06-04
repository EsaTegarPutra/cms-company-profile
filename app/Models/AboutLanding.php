<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutLanding extends Model
{
    use HasFactory;

    protected $table = 'about_landings';
    protected $guarded = ['id'];
}

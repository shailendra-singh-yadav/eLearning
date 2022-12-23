<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory;
    use softDeletes;

    protected $fillable = [
        'categories_name',
        'categories_slug',
        'brand_id',
        'categories_image',
        'created_by',
        'cate_des',
        'status'
    ];
}

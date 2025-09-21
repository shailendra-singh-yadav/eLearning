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
        'category_name',
        'category_slug',
        'sequence',
        'image',
        'thumbnail',
        'created_by',
        'description',
        'rating',
        'created_by',
        'status'
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerificationCode extends Model
{
    use HasFactory;
    protected $fillable = [
        'role',
        'user_id',
        'otp',
        'mobile_no',
        'is_verified',
        'expire_at',
    ];
}

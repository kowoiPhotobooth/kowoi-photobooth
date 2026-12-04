<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhotoSession extends Model
{
    protected $fillable = [
        'user_id',
        'session_code',
        'package_name',
        'price',
        'payment_status',
        'strip_path',
    ];

    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class)->orderBy('shot_order');
    }
}
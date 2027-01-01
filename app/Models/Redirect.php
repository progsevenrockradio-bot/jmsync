<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Redirect extends Model
{
    protected $fillable = [
        'from_path',
        'to_path',
        'status_code',
        'is_active',
    ];

    protected $casts = [
        'status_code' => 'integer',
        'is_active'   => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (Redirect $redirect) {
            $redirect->from_path = '/' . ltrim(trim($redirect->from_path), '/');
        });
    }
}


<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiToken extends Model
{
    protected $fillable = ['user_id', 'name', 'token', 'abilities', 'expires_at', 'last_used_at'];
    protected $hidden = ['token'];
    protected $casts = ['abilities' => 'array', 'expires_at' => 'datetime', 'last_used_at' => 'datetime'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function can(string $ability): bool { $a = $this->abilities ?? []; return in_array('*', $a) || in_array($ability, $a); }
    public function isExpired(): bool { return $this->expires_at !== null && $this->expires_at->isPast(); }
}

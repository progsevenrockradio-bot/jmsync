<?php

namespace App\Traits;

use App\Models\ApiToken;
use Illuminate\Support\Str;

trait HasApiTokens
{
    protected ?ApiToken $currentApiToken = null;
    public function apiTokens() { return $this->hasMany(ApiToken::class, 'user_id'); }
    public function currentApiToken(): ?ApiToken { return $this->currentApiToken; }
    public function withCurrentApiToken(?ApiToken $token): static { $this->currentApiToken = $token; return $this; }
    public function tokenCan(string $ability): bool { return $this->currentApiToken?->can($ability) ?? false; }
    public function createApiToken(string $name, array $abilities = ['*'], ?\DateTimeInterface $expiresAt = null): string
    {
        $plain = Str::random(40);
        $this->apiTokens()->create(['name' => $name, 'token' => hash('sha256', $plain), 'abilities' => $abilities, 'expires_at' => $expiresAt]);
        return $plain;
    }
}

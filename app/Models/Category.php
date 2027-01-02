<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'type', 'description', 'order'];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function scopePortfolio(\Illuminate\Database\Eloquent\Builder $query)
    {
        return $query->where('type', 'portfolio')->orderBy('order');
    }

    public function scopeBlog(\Illuminate\Database\Eloquent\Builder $query)
    {
        return $query->where('type', 'blog')->orderBy('order');
    }

    public function localizedName(string $locale = 'es'): string
    {
        if ($locale !== 'en') {
            return $this->name;
        }

        return match ($this->slug) {
            'web-design'    => 'Web Design',
            'app-design'    => 'App Design',
            'marketing'     => 'Marketing',
            'design-trends' => 'Design Trends',
            default         => $this->name,
        };
    }
}

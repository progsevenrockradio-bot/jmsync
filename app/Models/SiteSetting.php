<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'group'];

    /**
     * Get a setting value by key, with optional default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $settings = static::all()->pluck('value', 'key');
        $value = $settings->get($key, $default);

        // Fall back to config/jmsync.php if not in DB
        if ($value === null) {
            $value = config("jmsync.{$key}", $default);
        }

        return $value;
    }

    /**
     * Set a setting value.
     */
    public static function set(string $key, mixed $value, string $type = 'text', string $group = 'general'): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type, 'group' => $group]
        );
    }

    /**
     * Normalize a setting value as a strict boolean.
     */
    public static function toBoolean(mixed $value, bool $default = false): bool
    {
        $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        return $parsed ?? $default;
    }

    /**
     * Default settings definition used for idempotent initialization.
     *
     * @return array<string, array{0: string, 1: string, 2: string}>
     */
    public static function defaultDefinitions(): array
    {
        return [
            'site_name'              => ['JMSync', 'text', 'general'],
            'site_tagline'           => ['Trusted Design Partner', 'text', 'general'],
            'header_style'           => ['default', 'text', 'header'],
            'header_show_top_bar'    => ['1', 'boolean', 'header'],
            'header_top_info'        => ['Elche/Alicante &nbsp;|&nbsp; <a href="mailto:contacto@jmsync.es">contacto@jmsync.es</a>', 'text', 'header'],
            'footer_type'            => ['default', 'text', 'footer'],
            'footer_tagline'         => ['Soluciones digitales a medida en diseño, desarrollo web y estrategia digital bajo la marca JMSync.', 'text', 'footer'],
            'footer_copyright'       => ['&copy; ' . date('Y') . ' JMSync. Todos los derechos reservados.', 'text', 'footer'],
            'footer_address'         => ['Elche/Alicante', 'text', 'footer'],
            'footer_email'                   => ['contacto@jmsync.es', 'text', 'footer'],
            'footer_phone'                   => ['', 'text', 'footer'],
            'footer_show_newsletter'         => ['0', 'boolean', 'footer'],
            'seo_google_site_verification'   => ['', 'text', 'general'],
        ];
    }

    /**
     * Initialize missing default settings without overwriting existing values.
     */
    public static function ensureDefaults(): int
    {
        $created = 0;

        foreach (static::defaultDefinitions() as $key => [$value, $type, $group]) {
            $setting = static::firstOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => $type, 'group' => $group]
            );

            if ($setting->wasRecentlyCreated) {
                $created++;
            }
        }

        return $created;
    }

    /**
     * Get all settings as a key-value array, grouped.
     */
    public static function getAllGrouped(): array
    {
        return static::all()
            ->groupBy('group')
            ->map(fn($group) => $group->pluck('value', 'key'))
            ->toArray();
    }
}

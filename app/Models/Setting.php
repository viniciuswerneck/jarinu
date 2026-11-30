<?php

namespace App\Models;

use App\Support\WhatsApp;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Ajustes do site editáveis pelo admin. O que estiver vazio aqui cai no
 * valor do .env (quando existe um).
 */
class Setting extends Model
{
    private const CACHE_KEY = 'site-settings';

    public const ANALYTICS_PATTERN = '/^G-[A-Z0-9]{4,20}$/';

    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::cached()[$key] ?? null;

        return filled($value) ? $value : $default;
    }

    public static function put(string $key, mixed $value): void
    {
        self::query()->updateOrCreate(['key' => $key], ['value' => filled($value) ? (string) $value : null]);
        Cache::forget(self::CACHE_KEY);
    }

    public static function contactEmail(): ?string
    {
        return self::get('contact_email') ?: config('mail.contact_address') ?: config('mail.from.address');
    }

    public static function analyticsId(): ?string
    {
        $id = (string) (self::get('google_analytics_id') ?: config('services.google_analytics.id'));

        return preg_match(self::ANALYTICS_PATTERN, $id) ? $id : null;
    }

    public static function announcement(): ?string
    {
        return self::get('announcement_enabled') ? self::get('announcement_text') : null;
    }

    /**
     * @return array<string, string> rótulo => URL
     */
    public static function socialLinks(): array
    {
        return array_filter([
            'Instagram' => self::get('instagram_url'),
            'Facebook' => self::get('facebook_url'),
            'WhatsApp' => WhatsApp::url(self::get('whatsapp')),
        ]);
    }

    /**
     * @return array<string, string|null>
     */
    private static function cached(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn () => self::query()->pluck('value', 'key')->all());
        } catch (Throwable) {
            // Antes do migrate (ou sem banco) o site continua com os valores do .env.
            return [];
        }
    }
}

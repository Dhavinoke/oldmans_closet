<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
    ];

    /**
     * Get a setting value by key.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set a setting value.
     */
    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget("setting.{$key}");
    }

    /**
     * Get WhatsApp number.
     */
    public static function getWhatsappNumber(): string
    {
        return static::get('whatsapp_number', '6281234567890');
    }

    /**
     * Get WhatsApp link with message.
     */
    public static function getWhatsappLink(?string $message = null): string
    {
        $number = static::getWhatsappNumber();
        $link = "https://wa.me/{$number}";
        
        if ($message) {
            $link .= "?text=" . urlencode($message);
        }
        
        return $link;
    }

    /**
     * Clear settings cache when saved.
     */
    protected static function booted(): void
    {
        static::saved(function ($setting) {
            Cache::forget("setting.{$setting->key}");
        });

        static::deleted(function ($setting) {
            Cache::forget("setting.{$setting->key}");
        });
    }
}
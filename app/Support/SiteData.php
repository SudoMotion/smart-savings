<?php

namespace App\Support;

use App\Models\AboutUs;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SiteData
{
    public static function applicationName(): string
    {
        $name = Setting::current()->application_name;

        return filled($name) ? $name : (string) config('app.name');
    }

    public static function faviconUrl(?Setting $settings = null): ?string
    {
        return asset('images/favicon.png');
    }

    /**
     * @return array<string, mixed>
     */
    public static function settings(): array
    {
        $settings = Setting::current();

        return [
            'name' => self::applicationName(),
            'email' => $settings->email,
            'phone' => $settings->phone,
            'address' => $settings->address,
            'logo_url' => asset('images/logo.png'),
            'favicon_url' => self::faviconUrl($settings),
            'google_map_embed_link' => GoogleMapEmbed::normalize($settings->google_map_embed_link),
            'social_media' => collect($settings->social_media ?? [])
                ->filter(fn (array $item) => filled($item['platform'] ?? null) && filled($item['url'] ?? null))
                ->values()
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function aboutUs(): ?array
    {
        $aboutUs = AboutUs::current();

        if ($aboutUs->status !== 'active') {
            return null;
        }

        return [
            'title' => $aboutUs->title,
            'description' => $aboutUs->description,
            'image_url' => $aboutUs->image ? Storage::url($aboutUs->image) : null,
        ];
    }
}

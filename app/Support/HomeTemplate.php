<?php

namespace App\Support;

use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model as SettingTitle;

/**
 * The home page template of the current shop (config/templates.php). Stored as the shop setting "home_template".
 * A visitor may add ?tpl=t3 to see another template without saving it (the admin's "Preview" button).
 */
class HomeTemplate
{
    public const SETTING = 'home_template';

    public static function keys(): array
    {
        return array_keys(config('templates.templates'));
    }

    public static function valid(?string $key): bool
    {
        return $key !== null && in_array($key, self::keys(), true);
    }

    /** The saved choice of this shop (cached with the rest of the shop data); falls back to the default. */
    public static function saved(): string
    {
        if (!tenancy()->check()) {
            return config('templates.default');
        }

        $key = ShopCache::remember('home-template', 600, fn () => (string) SettingTitle::where('title', self::SETTING)->first()?->setting_values()->value('value'));

        return self::valid($key) ? $key : config('templates.default');
    }

    /** What the storefront shows now: a valid ?tpl= preview wins over the saved choice. */
    public static function active(?string $preview = null): string
    {
        return self::valid($preview) ? $preview : self::saved();
    }

    public static function save(string $key): void
    {
        $title = SettingTitle::firstOrCreate(['title' => self::SETTING], ['status' => 'active']);
        $value = $title->setting_values()->first();

        $value
            ? $value->update(['value' => $key])
            : $title->setting_values()->create(['value' => $key, 'status' => 'active']);

        ShopCache::bump();
    }
}

<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{

    public string $site_name = 'محمود عقار | Mahmoud Aqar';
    public string $site_email = 'info@elblasy.dev';
    public ?string $site_phone = '01068202484';
    public ?string $site_address = 'الجمهوريه - elblasy';
    public ?string $site_country = 'الجمهوريه';
    public string $site_currency = 'ر.ي';
    public string $site_default_language = 'ar';
    public ?string $facebook_url = null;
    public ?string $twitter_url = null;
    public ?string $github_url = null;
    public ?string $youtube_url = null;
    public string $footer_copyright = '© محمود عقار. جميع الحقوق محفوظة. تطوير elblasy.';

    public static function group(): string
    {
        return 'general';
    }
}

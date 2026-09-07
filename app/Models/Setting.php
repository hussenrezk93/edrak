<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'setting_key',
        'setting_value',
    ];

    public static function defaults(): array
    {
        return [
            'platform_name_ar' => 'إدراك',
            'platform_name_en' => 'Idraak',
            'support_email' => 'support@idraak.test',
            'support_phone' => '',
            'whatsapp_number' => '',
            'vodafone_number' => '',
            'instapay_handle' => '',
            'payment_instructions_ar' => '',
            'payment_instructions_en' => '',
            'maintenance_mode' => '0',
        ];
    }

    public static function allAsArray(): array
    {
        $defaults = self::defaults();

        $saved = self::query()
            ->pluck('setting_value', 'setting_key')
            ->toArray();

        return array_merge($defaults, $saved);
    }

    public static function setMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            self::updateOrCreate(
                ['setting_key' => $key],
                ['setting_value' => $value]
            );
        }
    }

    public static function value(string $key, mixed $default = null): mixed
    {
        $settings = self::allAsArray();

        return $settings[$key] ?? $default;
    }

    public static function normalizeWhatsapp(?string $phone): ?string
    {
        $phone = trim((string) $phone);

        if ($phone === '') {
            return null;
        }

        $phone = preg_replace('/[^0-9+]/', '', $phone);
        $phone = str_replace('+', '', $phone);

        if (str_starts_with($phone, '00')) {
            $phone = substr($phone, 2);
        }

        if (str_starts_with($phone, '0')) {
            $phone = '20' . substr($phone, 1);
        }

        return $phone ?: null;
    }

    public static function whatsappUrl(string $message = ''): ?string
    {
        $settings = self::allAsArray();

        $phone = self::normalizeWhatsapp($settings['whatsapp_number'] ?? null);

        if (!$phone) {
            return null;
        }

        $url = 'https://wa.me/' . $phone;

        if ($message !== '') {
            $url .= '?text=' . urlencode($message);
        }

        return $url;
    }
}

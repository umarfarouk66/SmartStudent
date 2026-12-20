<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = self::where('key', $key)->first();

        return $setting?->value ?? $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general'): self
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) ? json_encode($value) : (string) $value, 'group' => $group]
        );
    }

    public static function defaultGradingScale(): array
    {
        return [
            ['min' => 70, 'grade' => 'A', 'point' => 5.0, 'remark' => 'Excellent'],
            ['min' => 60, 'grade' => 'B', 'point' => 4.0, 'remark' => 'Very Good'],
            ['min' => 50, 'grade' => 'C', 'point' => 3.0, 'remark' => 'Good'],
            ['min' => 45, 'grade' => 'D', 'point' => 2.0, 'remark' => 'Fair'],
            ['min' => 40, 'grade' => 'E', 'point' => 1.0, 'remark' => 'Pass'],
            ['min' => 0, 'grade' => 'F', 'point' => 0.0, 'remark' => 'Fail'],
        ];
    }

    public static function gradingScale(): array
    {
        $raw = self::getValue('grading_scale');
        if ($raw) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded) && count($decoded) > 0) {
                usort($decoded, fn ($a, $b) => $b['min'] <=> $a['min']);

                return $decoded;
            }
        }

        return self::defaultGradingScale();
    }
}

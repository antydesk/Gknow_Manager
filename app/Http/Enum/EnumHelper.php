<?php

namespace App\Http\Enum;

trait EnumHelper
{
    public static function values(): array
    {
        return array_map(fn($case) => $case->value, self::cases());
    }

    public static function keys(): array
    {
        return array_map(fn($case) => $case->name, self::cases());
    }

    public static function keyValuePairs(): array
    {
        return array_combine(self::keys(), self::values());
    }

    public static function valueValuePairs(): array
    {
        return array_combine(self::values(), self::values());
    }

    public static function valueKeyPairs(): array
    {
        return array_combine(self::values(), self::keys());
    }

    public static function getKeyFromValue(int $value): ?string
    {
        $pairs = self::valueKeyPairs();
        return $pairs[$value] ?? null;
    }

    public static function getValueFromKey(string $key): ?int
    {
        $pairs = self::keyValuePairs();
        return $pairs[$key] ?? null;
    }
}

<?php

namespace App\Enum;

enum SupportLevel
{
    case BASIC;
    case STANDARD;
    case PREMIUM;

    public function label(): string
    {
        return match ($this) {
            self::BASIC => 'Basic',
            self::STANDARD => 'Standard',
            self::PREMIUM => 'Premium',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BASIC => 'primary',
            self::STANDARD => 'secondary',
            self::PREMIUM => 'success',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::BASIC => 'heroicon-o-star',
            self::STANDARD => 'heroicon-o-star',
            self::PREMIUM => 'heroicon-o-star',
        };
    }

    /**
     * Parse a string enum name into the corresponding unit enum case.
     */
    public static function fromString(?string $name): ?self
    {
        return match ($name) {
            'BASIC' => self::BASIC,
            'STANDARD' => self::STANDARD,
            'PREMIUM' => self::PREMIUM,
            default => null,
        };
    }
}

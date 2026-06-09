<?php

namespace App\Models;

enum item_type: string
{
    case Polo   = 'polo';
    case Blouse = 'blouse';
    case Skirt  = 'skirt';
    case Pants  = 'pants';

    public function label(): string
    {
        return match ($this) {
            self::Polo   => 'Polo',
            self::Blouse => 'Blouse',
            self::Skirt  => 'Skirt',
            self::Pants  => 'Pants',
        };
    }

    /**
     * Measurement fields relevant to this garment type.
     *
     * @return string[]
     */
    public function measurementFields(): array
    {
        return match ($this) {
            self::Polo   => ['sl', 'b', 'l', 'h', 'ah', 'sleeve', 'bc'],
            self::Blouse => ['sl', 'b', 'f', 'h', 'l', 'ah', 'sleeve', 'bc'],
            self::Skirt  => ['w', 'l', 'h'],
            self::Pants  => ['w', 'l', 'h', 'paa', 'tuhod', 'bagtak', 'cn'],
        };
    }
}
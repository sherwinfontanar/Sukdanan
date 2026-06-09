<?php

namespace App\Models;

enum order_status: string
{
    case Printed = 'printed';
    case Sewed   = 'sewed';
    case Called  = 'called';
    case Claimed = 'claimed';

    public function label(): string
    {
        return match ($this) {
            self::Printed => 'Printed',
            self::Sewed   => 'Sewed',
            self::Called  => 'Called',
            self::Claimed => 'Claimed',
        };
    }

    /**
     * Badge color hint for the React UI (Tailwind class suffix).
     */
    public function color(): string
    {
        return match ($this) {
            self::Printed => 'blue',
            self::Sewed   => 'yellow',
            self::Called  => 'orange',
            self::Claimed => 'green',
        };
    }

    /**
     * Returns statuses in their logical progression order.
     *
     * @return self[]
     */
    public static function progression(): array
    {
        return [self::Printed, self::Sewed, self::Called, self::Claimed];
    }
}
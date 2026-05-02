<?php

namespace Plugins\Shop\Enums;

enum ProductType: string
{
    case Physical = 'physical';
    case Digital  = 'digital';

    public function label(): string
    {
        return match ($this) {
            self::Physical => 'Physical',
            self::Digital  => 'Digital',
        };
    }
}

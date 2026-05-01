<?php

namespace App\Core;

/**
 * Represents a single stat widget on the admin dashboard.
 *
 * Plugins create and push instances of this class in a
 * CollectDashboardWidgets event listener registered in their boot() method.
 */
readonly class DashboardWidget
{
    public function __construct(
        public string $label,
        public int|string $value,
        public string $color = 'indigo',
        public ?string $href = null,
        public ?string $description = null,
        public bool $urgent = false,
    ) {
    }
}

<?php

namespace App\Events;

use App\Core\DashboardWidget;

/**
 * Mutable event fired by DashboardController.
 *
 * Active plugins listen for this event in their boot() method and call
 * add() to contribute stat widgets to the admin/author dashboard.
 *
 * Example (inside Plugin::boot()):
 *
 *   Event::listen(CollectDashboardWidgets::class, function ($event) {
 *       $event->add(new DashboardWidget('Total Articles', Article::count()));
 *   });
 */
class CollectDashboardWidgets
{
    /** @var list<DashboardWidget> */
    private array $widgets = [];

    public function add(DashboardWidget ...$widgets): void
    {
        array_push($this->widgets, ...$widgets);
    }

    /** @return list<DashboardWidget> */
    public function all(): array
    {
        return $this->widgets;
    }
}

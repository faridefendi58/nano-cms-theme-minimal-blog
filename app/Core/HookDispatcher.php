<?php

namespace App\Core;

use Illuminate\Support\Facades\Event;

/**
 * Thin wrapper around Laravel's event system for platform-level hooks.
 *
 * Plugins fire hooks via HookDispatcher::fire() and register listeners
 * via HookDispatcher::listen() inside their own Plugin::boot() method.
 *
 * Using this wrapper (instead of calling Event:: directly) means:
 *   - Hook names are documented in one place.
 *   - We can add middleware / logging to all platform events later.
 *   - Plugin code stays decoupled from the Laravel facade.
 */
class HookDispatcher
{
    /**
     * Fire a platform hook (dispatches a Laravel event).
     *
     * @param  object|string  $event  Either an event object or a string event name.
     * @param  mixed          $payload
     */
    public function fire(object|string $event, mixed $payload = []): void
    {
        Event::dispatch($event, $payload);
    }

    /**
     * Register a listener for a platform hook.
     *
     * @param  string|array<string>  $events
     * @param  \Closure|string|array<mixed>  $listener
     */
    public function listen(string|array $events, \Closure|string|array $listener): void
    {
        Event::listen($events, $listener);
    }
}

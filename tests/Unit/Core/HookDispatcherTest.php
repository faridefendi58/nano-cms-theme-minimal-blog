<?php

namespace Tests\Unit\Core;

use App\Core\HookDispatcher;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class HookDispatcherTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function fireDispatchesEventThroughLaravelEventSystem(): void
    {
        Event::fake();

        $dispatcher = new HookDispatcher();
        $dispatcher->fire('platform:boot');

        Event::assertDispatched('platform:boot');
    }

    #[Test]
    public function fireDispatchesEventObjectThroughLaravelEventSystem(): void
    {
        Event::fake();

        $event      = new \stdClass();
        $dispatcher = new HookDispatcher();
        $dispatcher->fire($event);

        Event::assertDispatched(\stdClass::class);
    }

    #[Test]
    public function listenRegistersCallbackForNamedEvent(): void
    {
        $received   = false;
        $dispatcher = new HookDispatcher();

        $dispatcher->listen('platform:boot', function () use (&$received): void {
            $received = true;
        });

        $dispatcher->fire('platform:boot');

        $this->assertTrue($received);
    }

    #[Test]
    public function listenRegistersCallbackForMultipleEvents(): void
    {
        $count      = 0;
        $dispatcher = new HookDispatcher();

        $dispatcher->listen(
            ['platform:boot', 'admin:nav.items'],
            function () use (&$count): void {
                $count++;
            }
        );

        $dispatcher->fire('platform:boot');
        $dispatcher->fire('admin:nav.items');

        $this->assertSame(2, $count);
    }
}

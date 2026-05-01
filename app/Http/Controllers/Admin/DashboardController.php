<?php

namespace App\Http\Controllers\Admin;

use App\Events\CollectDashboardWidgets;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $event = new CollectDashboardWidgets();
        Event::dispatch($event);

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        return view('admin.dashboard', [
            'widgets'    => $event->all(),
            'totalUsers' => $user?->isAdmin() ? User::count() : null,
        ]);
    }
}

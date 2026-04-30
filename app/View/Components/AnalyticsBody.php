<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AnalyticsBody extends Component
{
    public function render(): View|string
    {
        /** @phpstan-ignore method.impossibleType */
        if (view()->exists('analytics::components.body')) {
            /** @phpstan-ignore argument.type */
            return view('analytics::components.body');
        }

        return '';
    }
}

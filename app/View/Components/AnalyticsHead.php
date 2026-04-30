<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AnalyticsHead extends Component
{
    public function render(): View|string
    {
        /** @phpstan-ignore method.impossibleType */
        if (view()->exists('analytics::components.head')) {
            /** @phpstan-ignore argument.type */
            return view('analytics::components.head');
        }

        return '';
    }
}

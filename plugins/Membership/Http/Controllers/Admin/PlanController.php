<?php

namespace Plugins\Membership\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Plugins\Membership\Enums\PlanFeature;
use Plugins\Membership\Http\Requests\StorePlanRequest;
use Plugins\Membership\Http\Requests\UpdatePlanRequest;
use Plugins\Membership\Models\Plan;

class PlanController extends Controller
{
    public function index(): View
    {
        $plans = Plan::orderBy('sort_order')->orderBy('id')->get();

        return view('membership::admin.plans.index', compact('plans'));
    }

    public function create(): View
    {
        $features = PlanFeature::cases();

        return view('membership::admin.plans.create', compact('features'));
    }

    public function store(StorePlanRequest $request): RedirectResponse
    {
        $validated             = $request->validated();
        $validated['features'] = $this->normalizeFeatures($validated['features'] ?? []);

        Plan::create($validated);

        return redirect()->route('admin.plans.index')->with('success', 'Plan created.');
    }

    public function edit(Plan $plan): View
    {
        $features = PlanFeature::cases();

        return view('membership::admin.plans.edit', compact('plan', 'features'));
    }

    public function update(UpdatePlanRequest $request, Plan $plan): RedirectResponse
    {
        $validated             = $request->validated();
        $validated['features'] = $this->normalizeFeatures($validated['features'] ?? []);

        $plan->update($validated);

        return redirect()->route('admin.plans.index')->with('success', 'Plan updated.');
    }

    public function destroy(Plan $plan): RedirectResponse
    {
        $plan->delete();

        return redirect()->route('admin.plans.index')->with('success', 'Plan deleted.');
    }

    public function toggle(Plan $plan): RedirectResponse
    {
        $plan->update(['is_active' => !$plan->is_active]);
        $label = $plan->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Plan \"{$plan->name}\" {$label}.");
    }

    // -------------------------------------------------------------------------
    // Internals
    // -------------------------------------------------------------------------

    /**
     * Build a complete feature map (all keys present) from raw checkbox input.
     *
     * @param  array<string, mixed> $input
     * @return array<string, bool>
     */
    private function normalizeFeatures(array $input): array
    {
        return collect(PlanFeature::cases())
            ->mapWithKeys(fn(PlanFeature $f) => [$f->value => isset($input[$f->value])])
            ->all();
    }
}

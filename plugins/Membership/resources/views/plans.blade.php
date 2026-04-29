<x-app-layout>

    {{-- =========================================================
         PAGE HERO
         ========================================================= --}}
    <div class="bg-gray-50 dark:bg-gradient-to-r dark:from-gray-950 dark:to-gray-900 border-b border-gray-200 dark:border-white/5 pt-24 pb-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-xs font-semibold text-amber-500 dark:text-amber-400 uppercase tracking-widest mb-2">Membership</p>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-3">Choose Your Plan</h1>
            <p class="text-gray-500 dark:text-gray-400 max-w-lg mx-auto">
                Subscribe to unlock premium trading articles, strategies, and market analysis.
                Cancel or change anytime.
            </p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Flash messages --}}
        @foreach (['success', 'info', 'error'] as $flash)
            @if (session($flash))
                <div @class([
                    'mb-6 rounded-xl px-4 py-3 text-sm font-medium border',
                    'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/20' => $flash === 'success',
                    'bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 border-blue-200 dark:border-blue-500/20'                   => $flash === 'info',
                    'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border-red-200 dark:border-red-500/20'                         => $flash === 'error',
                ])>{{ session($flash) }}</div>
            @endif
        @endforeach

        @if ($plans->isEmpty())
            <div class="text-center py-16">
                <p class="text-gray-400 dark:text-gray-500">No membership plans are currently available.</p>
                <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Please check back later or contact support.</p>
            </div>
        @else
            {{-- Plan cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach ($plans as $index => $plan)
                    <div @class([
                        'relative flex flex-col rounded-2xl border overflow-hidden transition-shadow hover:shadow-lg',
                        'border-amber-400 dark:border-amber-500/60 shadow-md shadow-amber-500/10' => $index === 1,
                        'border-gray-200 dark:border-white/10' => $index !== 1,
                        'bg-white dark:bg-gray-900',
                    ])>
                        {{-- Popular badge --}}
                        @if ($index === 1)
                            <div class="absolute top-0 right-0">
                                <div class="bg-gradient-to-r from-amber-500 to-orange-500 text-gray-950 text-xs font-bold px-3 py-1 rounded-bl-xl">
                                    Most Popular
                                </div>
                            </div>
                        @endif

                        <div class="p-6 flex-1">
                            {{-- Plan header --}}
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-1">{{ $plan->name }}</h2>
                            @if ($plan->description)
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-5">{{ $plan->description }}</p>
                            @endif

                            {{-- Price --}}
                            <div class="mb-6">
                                @if ($plan->isFree())
                                    <span class="text-4xl font-extrabold text-gray-900 dark:text-white">Free</span>
                                @else
                                    <span class="text-4xl font-extrabold text-gray-900 dark:text-white">
                                        ${{ number_format((float) $plan->price, 2) }}
                                    </span>
                                    <span class="text-sm text-gray-400 dark:text-gray-500 ml-1">
                                        / {{ $plan->duration_days }} days
                                    </span>
                                @endif
                            </div>

                            {{-- Features --}}
                            <ul class="space-y-2.5">
                                @foreach (\Plugins\Membership\Enums\PlanFeature::cases() as $feature)
                                    @php $has = $plan->hasFeature($feature); @endphp
                                    <li class="flex items-center gap-2.5">
                                        @if ($has)
                                            <span class="flex-shrink-0 w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-500/20 flex items-center justify-center">
                                                <svg class="w-3 h-3 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </span>
                                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $feature->label() }}</span>
                                        @else
                                            <span class="flex-shrink-0 w-5 h-5 rounded-full bg-gray-100 dark:bg-white/5 flex items-center justify-center">
                                                <svg class="w-3 h-3 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </span>
                                            <span class="text-sm text-gray-400 dark:text-gray-600 line-through">{{ $feature->label() }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- CTA --}}
                        <div class="px-6 pb-6">
                            <a href="{{ route('membership.order', $plan) }}"
                               @class([
                                   'block w-full text-center py-3 rounded-xl font-semibold text-sm transition-all',
                                   'bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-gray-950 shadow-sm shadow-amber-500/20' => $index === 1,
                                   'bg-gray-900 dark:bg-white hover:bg-gray-800 dark:hover:bg-gray-100 text-white dark:text-gray-900' => $index !== 1,
                               ])>
                                Subscribe Now
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="text-center text-xs text-gray-400 dark:text-gray-500 mt-8">
                Payment is processed via bank transfer. Your membership activates after admin verification (within 24 hours).
            </p>
        @endif

    </div>
</x-app-layout>

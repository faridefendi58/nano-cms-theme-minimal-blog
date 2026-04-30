<x-layouts.admin title="Analytics — Tracking Code">

    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Analytics &amp; Tracking</h2>
        <p class="text-sm text-gray-500 mt-0.5">
            Configure Google Analytics (GA4) or Google Tag Manager without touching any code.
        </p>
    </div>

    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            <svg class="h-4 w-4 shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.analytics.settings.update') }}" class="space-y-6">
        @csrf

        {{-- ── Enable / Disable ────────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-900">Status</h3>
                <p class="text-xs text-gray-400 mt-0.5">Tracking scripts are injected into every page when enabled.</p>
            </div>
            <div class="px-6 py-5">
                <label class="flex cursor-pointer items-center gap-4">
                    <div class="relative">
                        <input type="hidden" name="enabled" value="0">
                        <input type="checkbox" id="enabled" name="enabled" value="1"
                               class="sr-only peer" {{ $enabled ? 'checked' : '' }}>
                        <div class="h-6 w-11 rounded-full bg-gray-200 peer-checked:bg-indigo-600 transition-colors"></div>
                        <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5"></div>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-900">Enable tracking</span>
                        <p class="text-xs text-gray-400 mt-0.5">Scripts are not injected when disabled, regardless of IDs entered below.</p>
                    </div>
                </label>
            </div>
        </div>

        {{-- ── Google Analytics 4 ───────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4 flex items-center gap-3">
                <svg class="h-5 w-5 text-orange-500 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M22.84 2.998C22.84 1.343 21.497 0 19.842 0c-1.657 0-3 1.343-3 2.998v18.004c0 1.655 1.343 2.998 3 2.998 1.655 0 2.998-1.343 2.998-2.998V2.998zM13.5 8.998c0-1.655-1.345-3-3-3-1.657 0-3 1.345-3 3v12.004c0 1.655 1.343 2.998 3 2.998 1.655 0 3-1.343 3-2.998V8.998zM4.158 16a2.998 2.998 0 100 5.996 2.998 2.998 0 000-5.996z"/>
                </svg>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Google Analytics 4 (GA4)</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Sends pageviews and events directly to your GA4 property.</p>
                </div>
            </div>
            <div class="px-6 py-5 grid grid-cols-1 gap-5 sm:grid-cols-3 sm:gap-6">
                <div>
                    <label for="ga4_id" class="block text-sm font-medium text-gray-700">Measurement ID</label>
                    <p class="mt-0.5 text-xs text-gray-400">Found in <strong>Admin → Data Streams</strong> in your GA4 property.</p>
                </div>
                <div class="sm:col-span-2">
                    <input
                        type="text"
                        id="ga4_id"
                        name="ga4_id"
                        value="{{ old('ga4_id', $ga4Id) }}"
                        placeholder="G-XXXXXXXXXX"
                        maxlength="30"
                        class="w-full rounded-lg border-gray-300 text-sm font-mono shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('ga4_id') border-red-400 @enderror"
                    >
                    <p class="mt-1.5 text-xs text-gray-400">Leave blank to disable GA4. Format: <code class="bg-gray-100 px-1 rounded">G-XXXXXXXXXX</code></p>
                </div>
            </div>
        </div>

        {{-- ── Google Tag Manager ───────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4 flex items-center gap-3">
                <svg class="h-5 w-5 text-blue-500 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm-.55 17.89l-4.43-4.436 1.415-1.414 3.016 3.022 6.586-6.587 1.414 1.415-8.001 8z"/>
                </svg>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Google Tag Manager (GTM)</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Loads a GTM container to manage all your tags from one place.</p>
                </div>
            </div>
            <div class="px-6 py-5 grid grid-cols-1 gap-5 sm:grid-cols-3 sm:gap-6">
                <div>
                    <label for="gtm_id" class="block text-sm font-medium text-gray-700">Container ID</label>
                    <p class="mt-0.5 text-xs text-gray-400">Found at the top of your <strong>GTM workspace</strong>.</p>
                </div>
                <div class="sm:col-span-2">
                    <input
                        type="text"
                        id="gtm_id"
                        name="gtm_id"
                        value="{{ old('gtm_id', $gtmId) }}"
                        placeholder="GTM-XXXXXXX"
                        maxlength="20"
                        class="w-full rounded-lg border-gray-300 text-sm font-mono shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('gtm_id') border-red-400 @enderror"
                    >
                    <p class="mt-1.5 text-xs text-gray-400">Leave blank to disable GTM. Format: <code class="bg-gray-100 px-1 rounded">GTM-XXXXXXX</code></p>
                </div>
            </div>
        </div>

        {{-- ── Tip ──────────────────────────────────────────────────────── --}}
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800">
            <p class="font-medium mb-1">GA4 vs GTM — which should I use?</p>
            <ul class="list-disc list-inside space-y-1 text-xs text-amber-700">
                <li>Use <strong>GA4 only</strong> if you just need basic page analytics and no other third-party tags.</li>
                <li>Use <strong>GTM only</strong> if you manage GA4 (and other tags) via Tag Manager — configure GA4 inside GTM instead.</li>
                <li>If both IDs are set, both scripts are injected. You may end up double-counting hits if GA4 is also configured inside GTM.</li>
            </ul>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-6 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition shadow-sm">
                Save Settings
            </button>
        </div>

    </form>

</x-layouts.admin>

<x-layouts.admin title="Settings">

    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Site Settings</h2>
        <p class="text-sm text-gray-500 mt-0.5">Configure your website's general options.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            <svg class="h-4 w-4 shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf
        @method('PATCH')

        {{-- ── General ─────────────────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-900">General</h3>
                <p class="text-xs text-gray-400 mt-0.5">Basic identity of your site.</p>
            </div>
            <div class="divide-y divide-gray-50 px-6">

                {{-- Site name --}}
                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                    <div>
                        <label for="site_name" class="block text-sm font-medium text-gray-700">Site Name</label>
                        <p class="mt-0.5 text-xs text-gray-400">Displayed in the browser tab and emails.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <input
                            type="text"
                            id="site_name"
                            name="site_name"
                            value="{{ old('site_name', $settings->get('site_name', config('app.name'))) }}"
                            class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('site_name') border-red-400 @enderror"
                            required
                        >
                        @error('site_name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Site description --}}
                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                    <div>
                        <label for="site_description" class="block text-sm font-medium text-gray-700">Site Description</label>
                        <p class="mt-0.5 text-xs text-gray-400">Short tagline shown in meta tags.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <input
                            type="text"
                            id="site_description"
                            name="site_description"
                            value="{{ old('site_description', $settings->get('site_description')) }}"
                            class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('site_description') border-red-400 @enderror"
                            placeholder="Professional trading education and mentorship"
                        >
                        @error('site_description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Footer text --}}
                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                    <div>
                        <label for="footer_text" class="block text-sm font-medium text-gray-700">Footer Text</label>
                        <p class="mt-0.5 text-xs text-gray-400">Copyright line in the site footer.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <input
                            type="text"
                            id="footer_text"
                            name="footer_text"
                            value="{{ old('footer_text', $settings->get('footer_text')) }}"
                            class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('footer_text') border-red-400 @enderror"
                            placeholder="© {{ date('Y') }} {{ config('app.name') }}. All rights reserved."
                        >
                        @error('footer_text')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Contact ──────────────────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-900">Contact</h3>
                <p class="text-xs text-gray-400 mt-0.5">Email addresses used for notifications and public display.</p>
            </div>
            <div class="divide-y divide-gray-50 px-6">

                {{-- Admin email --}}
                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                    <div>
                        <label for="admin_email" class="block text-sm font-medium text-gray-700">Admin Email</label>
                        <p class="mt-0.5 text-xs text-gray-400">Receives system notifications.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <input
                            type="email"
                            id="admin_email"
                            name="admin_email"
                            value="{{ old('admin_email', $settings->get('admin_email', config('mail.from.address'))) }}"
                            class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('admin_email') border-red-400 @enderror"
                            required
                        >
                        @error('admin_email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Contact email --}}
                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                    <div>
                        <label for="contact_email" class="block text-sm font-medium text-gray-700">Contact Email</label>
                        <p class="mt-0.5 text-xs text-gray-400">Shown publicly on the site (optional).</p>
                    </div>
                    <div class="sm:col-span-2">
                        <input
                            type="email"
                            id="contact_email"
                            name="contact_email"
                            value="{{ old('contact_email', $settings->get('contact_email')) }}"
                            class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('contact_email') border-red-400 @enderror"
                            placeholder="contact@example.com"
                        >
                        @error('contact_email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Content ──────────────────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-900">Content</h3>
                <p class="text-xs text-gray-400 mt-0.5">Controls how content is presented.</p>
            </div>
            <div class="divide-y divide-gray-50 px-6">

                {{-- Items per page --}}
                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                    <div>
                        <label for="items_per_page" class="block text-sm font-medium text-gray-700">Items Per Page</label>
                        <p class="mt-0.5 text-xs text-gray-400">Default pagination size for article lists.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <input
                            type="number"
                            id="items_per_page"
                            name="items_per_page"
                            value="{{ old('items_per_page', $settings->get('items_per_page', 12)) }}"
                            min="1"
                            max="200"
                            class="block w-40 rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('items_per_page') border-red-400 @enderror"
                            required
                        >
                        @error('items_per_page')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Appearance ───────────────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-900">Appearance</h3>
                <p class="text-xs text-gray-400 mt-0.5">
                    Choose which theme is displayed to visitors.
                    Use the <a href="{{ route('admin.themes.index') }}" class="text-indigo-600 hover:underline">Themes page</a> for detailed theme info.
                </p>
            </div>
            <div class="px-6">
                <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                    <div>
                        <label for="active_theme" class="block text-sm font-medium text-gray-700">Active Theme</label>
                        <p class="mt-0.5 text-xs text-gray-400">The theme applied to the public-facing site.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <select
                            id="active_theme"
                            name="active_theme"
                            class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('active_theme') border-red-400 @enderror"
                        >
                            @foreach ($allThemes as $theme)
                                <option
                                    value="{{ $theme->slug() }}"
                                    @selected(old('active_theme', $activeSlug) === $theme->slug())
                                >
                                    {{ $theme->name() }} ({{ $theme->slug() }})
                                </option>
                            @endforeach
                        </select>
                        @error('active_theme')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        @if ($allThemes->isEmpty())
                            <p class="mt-1 text-xs text-amber-600">No themes discovered in the <code>themes/</code> directory.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button
                type="submit"
                class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition"
            >
                Save Settings
            </button>
        </div>

    </form>

</x-layouts.admin>

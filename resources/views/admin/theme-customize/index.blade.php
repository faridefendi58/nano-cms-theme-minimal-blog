<x-layouts.admin :title="$theme->name() . ' — Customize'">

    {{-- Breadcrumb --}}
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.themes.index') }}" class="hover:text-gray-700">Themes</a>
            <span>/</span>
            <span class="font-medium text-gray-700">{{ $theme->name() }}</span>
            <span>/</span>
            <span>Customize</span>
        </div>
        <h2 class="text-xl font-bold text-gray-900">{{ $theme->name() }} — Workspace</h2>
        <p class="text-sm text-gray-500 mt-0.5">Manage everything that belongs to this theme.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">

        {{-- Pages --}}
        <a href="{{ route('admin.theme-pages.index', $theme->slug()) }}"
           class="group flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm hover:border-indigo-300 hover:shadow-md transition-all">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-gray-900 group-hover:text-indigo-700 transition-colors">Pages</p>
                <p class="text-sm text-gray-500 mt-0.5">
                    Edit static content pages like About, Contact, Privacy Policy.
                    <span class="font-medium text-gray-700">{{ $pageCount }} page{{ $pageCount !== 1 ? 's' : '' }}</span>.
                </p>
            </div>
            <div class="mt-auto flex items-center gap-1 text-xs font-semibold text-indigo-600 group-hover:gap-2 transition-all">
                Manage Pages
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>

        {{-- Site Identity --}}
        <a href="{{ route('admin.theme-customize.identity', $theme->slug()) }}"
           class="group flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm hover:border-indigo-300 hover:shadow-md transition-all">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-pink-50 text-pink-600 group-hover:bg-pink-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-gray-900 group-hover:text-indigo-700 transition-colors">Site Identity</p>
                <p class="text-sm text-gray-500 mt-0.5">Upload the logo and favicon shown in the navigation bar and browser tab.</p>
            </div>
            <div class="mt-auto flex items-center gap-1 text-xs font-semibold text-indigo-600 group-hover:gap-2 transition-all">
                Edit Identity
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>

        {{-- Navigation --}}
        <a href="{{ route('admin.theme-customize.menu', $theme->slug()) }}"
           class="group flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm hover:border-indigo-300 hover:shadow-md transition-all">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M4 6h16M4 12h10M4 18h7"/>
                </svg>
            </div>
            <div>
                <p class="font-semibold text-gray-900 group-hover:text-indigo-700 transition-colors">Navigation Menu</p>
                <p class="text-sm text-gray-500 mt-0.5">Add custom links to this theme's navigation bar alongside plugin-contributed links.</p>
            </div>
            <div class="mt-auto flex items-center gap-1 text-xs font-semibold text-indigo-600 group-hover:gap-2 transition-all">
                Edit Menu
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>

    </div>

</x-layouts.admin>

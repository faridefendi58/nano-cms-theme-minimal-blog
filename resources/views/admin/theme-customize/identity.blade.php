<x-layouts.admin :title="$theme->name() . ' — Site Identity'">

    {{-- Breadcrumb --}}
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.themes.index') }}" class="hover:text-gray-700">Themes</a>
            <span>/</span>
            <a href="{{ route('admin.theme-customize.index', $theme->slug()) }}" class="hover:text-gray-700">{{ $theme->name() }}</a>
            <span>/</span>
            <span>Site Identity</span>
        </div>
        <h2 class="text-xl font-bold text-gray-900">Site Identity</h2>
        <p class="text-sm text-gray-500 mt-0.5">Logo and favicon for the <span class="font-medium">{{ $theme->name() }}</span> theme.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            <svg class="h-4 w-4 shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.theme-customize.identity.update', $theme->slug()) }}"
          enctype="multipart/form-data"
          class="space-y-6"
          x-data="{
              logoPreview: {{ $logoUrl ? Js::from($logoUrl) : 'null' }},
              iconPreview: {{ $iconUrl ? Js::from($iconUrl) : 'null' }},
              removeLogo: false,
              removeIcon: false,
          }">
        @csrf

        {{-- ── Logo ──────────────────────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-900">Site Logo</h3>
                <p class="text-xs text-gray-400 mt-0.5">Displayed in the navigation bar. Recommended: PNG or SVG, transparent background, max 2 MB.</p>
            </div>
            <div class="px-6 py-5 grid grid-cols-1 gap-6 sm:grid-cols-3 sm:gap-8">

                {{-- Preview --}}
                <div class="flex flex-col items-center justify-center gap-3">
                    <div class="relative flex h-24 w-full items-center justify-center rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 overflow-hidden">
                        <template x-if="logoPreview && !removeLogo">
                            <img :src="logoPreview" alt="Logo preview" class="max-h-16 max-w-full object-contain p-2">
                        </template>
                        <template x-if="!logoPreview || removeLogo">
                            <span class="text-xs text-gray-400">No logo set</span>
                        </template>
                    </div>
                    <template x-if="logoPreview && !removeLogo">
                        <button type="button"
                                @click="removeLogo = true; logoPreview = null"
                                class="text-xs text-red-500 hover:text-red-700 underline">
                            Remove logo
                        </button>
                    </template>
                    <input type="hidden" name="remove_logo" :value="removeLogo ? '1' : '0'">
                </div>

                {{-- Upload --}}
                <div class="sm:col-span-2 flex flex-col justify-center gap-2">
                    <label for="site_logo" class="block text-sm font-medium text-gray-700">Upload new logo</label>
                    <input
                        type="file"
                        id="site_logo"
                        name="site_logo"
                        accept="image/png,image/jpeg,image/webp,image/svg+xml"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 @error('site_logo') border border-red-300 rounded-lg @enderror"
                        @change="removeLogo = false; const f = $event.target.files[0]; logoPreview = f ? URL.createObjectURL(f) : logoPreview;"
                    >
                    @error('site_logo')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-400">JPG, PNG, WebP or SVG · max 2 MB</p>
                </div>

            </div>
        </div>

        {{-- ── Favicon ───────────────────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-900">Favicon</h3>
                <p class="text-xs text-gray-400 mt-0.5">Shown in browser tabs and bookmarks. Recommended: 32×32 px ICO or PNG, max 512 KB.</p>
            </div>
            <div class="px-6 py-5 grid grid-cols-1 gap-6 sm:grid-cols-3 sm:gap-8">

                {{-- Preview --}}
                <div class="flex flex-col items-center justify-center gap-3">
                    <div class="relative flex h-24 w-full items-center justify-center rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 overflow-hidden">
                        <template x-if="iconPreview && !removeIcon">
                            <img :src="iconPreview" alt="Favicon preview" class="h-8 w-8 object-contain">
                        </template>
                        <template x-if="!iconPreview || removeIcon">
                            <span class="text-xs text-gray-400">No favicon set</span>
                        </template>
                    </div>
                    <template x-if="iconPreview && !removeIcon">
                        <button type="button"
                                @click="removeIcon = true; iconPreview = null"
                                class="text-xs text-red-500 hover:text-red-700 underline">
                            Remove favicon
                        </button>
                    </template>
                    <input type="hidden" name="remove_icon" :value="removeIcon ? '1' : '0'">
                </div>

                {{-- Upload --}}
                <div class="sm:col-span-2 flex flex-col justify-center gap-2">
                    <label for="site_icon" class="block text-sm font-medium text-gray-700">Upload new favicon</label>
                    <input
                        type="file"
                        id="site_icon"
                        name="site_icon"
                        accept="image/png,image/jpeg,image/webp,image/x-icon"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 @error('site_icon') border border-red-300 rounded-lg @enderror"
                        @change="removeIcon = false; const f = $event.target.files[0]; iconPreview = f ? URL.createObjectURL(f) : iconPreview;"
                    >
                    @error('site_icon')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-400">ICO, PNG or WebP · max 512 KB · 32×32 px recommended</p>
                </div>

            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.theme-customize.index', $theme->slug()) }}"
               class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                ← Back to Workspace
            </a>
            <button type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
                Save Identity
            </button>
        </div>

    </form>

</x-layouts.admin>

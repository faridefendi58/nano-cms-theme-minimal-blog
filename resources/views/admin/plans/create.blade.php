<x-layouts.admin title="Create Plan">

    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('admin.plans.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Plans</a>
        <span class="text-gray-300">/</span>
        <h2 class="text-lg font-semibold text-gray-700">New Plan</h2>
    </div>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('admin.plans.store') }}"
              x-data="{ name: '{{ old('name') }}',
                        slug: '{{ old('slug') }}',
                        slugEdited: {{ old('slug') ? 'true' : 'false' }},
                        syncSlug() { if (!this.slugEdited) {
                            this.slug = this.name.toLowerCase().replace(/[^a-z0-9]+/g,\'-\').replace(/^-|-$/g,\'\');
                        }}
                      }">
            @csrf

            <div class="rounded-2xl bg-white shadow divide-y divide-gray-100">

                {{-- Basic info --}}
                <div class="px-6 py-6 space-y-5">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Basic Info</h3>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Plan Name</label>
                        <input type="text" name="name" x-model="name" @input="syncSlug()"
                               value="{{ old('name') }}"
                               class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                               required>
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug (URL key)</label>
                        <input type="text" name="slug" x-model="slug" @input="slugEdited = true"
                               class="w-full rounded-lg border-gray-300 text-sm shadow-sm font-mono focus:border-indigo-400 focus:ring-indigo-400"
                               required>
                        @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                                  >{{ old('description') }}</textarea>
                        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Pricing --}}
                <div class="px-6 py-6 space-y-5">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Pricing & Duration</h3>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price (USD)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400 text-sm">$</span>
                                <input type="number" name="price" step="0.01" min="0"
                                       value="{{ old('price', '0.00') }}"
                                       class="w-full pl-7 rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                                       required>
                            </div>
                            @error('price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Duration (days)</label>
                            <input type="number" name="duration_days" min="1"
                                   value="{{ old('duration_days', 30) }}"
                                   class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                                   required>
                            @error('duration_days') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                            <input type="number" name="sort_order" min="0"
                                   value="{{ old('sort_order', 0) }}"
                                   class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                        </div>

                        <div class="flex items-end pb-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1"
                                       {{ old('is_active', true) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400">
                                <span class="text-sm font-medium text-gray-700">Active (visible to members)</span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Features --}}
                <div class="px-6 py-6 space-y-3">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Features</h3>
                    @foreach ($features as $feature)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox"
                                   name="features[{{ $feature->value }}]"
                                   value="1"
                                   {{ old('features.' . $feature->value) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400">
                            <span class="text-sm text-gray-700">{{ $feature->label() }}</span>
                        </label>
                    @endforeach
                </div>

                {{-- Payment instructions --}}
                <div class="px-6 py-6 space-y-3">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Payment Instructions</h3>
                    <p class="text-xs text-gray-400">
                        Shown on the invoice page. Include bank name, account number, and reference instructions.
                    </p>
                    <textarea name="payment_instructions" rows="6"
                              class="w-full rounded-lg border-gray-300 text-sm font-mono shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                              >{{ old('payment_instructions') }}</textarea>
                    @error('payment_instructions') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Actions --}}
                <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3">
                    <a href="{{ route('admin.plans.index') }}"
                       class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">
                        Cancel
                    </a>
                    <button type="submit"
                            class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                        Create Plan
                    </button>
                </div>

            </div>
        </form>
    </div>

</x-layouts.admin>

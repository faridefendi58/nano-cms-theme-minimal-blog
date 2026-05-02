{{-- Shared product form partial --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Main fields --}}
    <div class="lg:col-span-2 space-y-5">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Slug <span class="text-red-500">*</span></label>
            <input type="text" name="slug" value="{{ old('slug', $product->slug ?? '') }}" required
                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            @error('slug')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Short Description</label>
            <textarea name="short_description" rows="2" maxlength="500"
                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('short_description', $product->short_description ?? '') }}</textarea>
            @error('short_description')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="8"
                class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $product->description ?? '') }}</textarea>
        </div>

        {{-- Pricing --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Price <span class="text-red-500">*</span></label>
                <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" min="0" step="0.01" required
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                @error('price')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sale Price</label>
                <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price ?? '') }}" min="0" step="0.01"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
        </div>

        {{-- SKU / Stock --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                @error('sku')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Stock <small class="text-gray-400">(leave blank = unlimited)</small></label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock ?? '') }}" min="0"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
        </div>

        {{-- Cover image --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cover Image</label>
            @if(isset($product) && $product->cover_image)
                <img src="{{ Storage::url($product->cover_image) }}" class="w-24 h-24 rounded-lg object-cover mb-2">
            @endif
            <input type="file" name="cover_image" accept="image/*"
                class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:text-sm file:font-medium hover:file:bg-indigo-100">
            @error('cover_image')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        {{-- Gallery --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Gallery Images</label>
            @if(isset($product) && $product->images->isNotEmpty())
                <div class="flex flex-wrap gap-2 mb-2">
                    @foreach($product->images as $img)
                        <img src="{{ Storage::url($img->path) }}" class="w-16 h-16 rounded-lg object-cover">
                    @endforeach
                </div>
            @endif
            <input type="file" name="images[]" accept="image/*" multiple
                class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:text-sm file:font-medium hover:file:bg-indigo-100">
        </div>

        {{-- Digital file (shown only for digital type) --}}
        <div x-show="productType === 'digital'" x-cloak>
            <label class="block text-sm font-medium text-gray-700 mb-1">Digital File</label>
            @if(isset($product) && $product->digital_file)
                <p class="text-xs text-gray-400 mb-1">Current file: {{ basename($product->digital_file) }}</p>
            @endif
            <input type="file" name="digital_file"
                class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:text-sm file:font-medium hover:file:bg-indigo-100">
            @error('digital_file')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
        </div>

        {{-- SEO --}}
        <div class="border-t border-gray-200 pt-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">SEO</h3>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">SEO Title</label>
                    <input type="text" name="seo_title" value="{{ old('seo_title', $product->seo_title ?? '') }}" maxlength="70"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">SEO Description</label>
                    <textarea name="seo_description" rows="2" maxlength="300"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('seo_description', $product->seo_description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4 space-y-4 text-sm">
            <div>
                <label class="block font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                <select name="type" x-model="productType" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="physical" @selected(old('type', $product->type->value ?? 'physical') === 'physical')>Physical</option>
                    <option value="digital"  @selected(old('type', $product->type->value ?? 'physical') === 'digital')>Digital</option>
                </select>
            </div>
            <div>
                <label class="block font-medium text-gray-700 mb-1">Category</label>
                <select name="category_id" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">— No category —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div x-show="productType === 'physical'" x-cloak>
                <label class="block font-medium text-gray-700 mb-1">Weight (kg)</label>
                <input type="number" name="weight" value="{{ old('weight', $product->weight ?? '') }}" min="0" step="0.01"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="rounded" @checked(old('is_active', $product->is_active ?? true))>
                <label for="is_active" class="text-sm text-gray-700">Active (visible in shop)</label>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" class="rounded" @checked(old('is_featured', $product->is_featured ?? false))>
                <label for="is_featured" class="text-sm text-gray-700">Featured product</label>
            </div>
        </div>

        <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition text-sm">
            Save Product
        </button>
        <a href="{{ route('admin.shop.products.index') }}" class="block w-full text-center py-2.5 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
            Cancel
        </a>
    </div>
</div>

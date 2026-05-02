<x-layouts.admin title="Edit Product">
    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('admin.shop.products.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Edit: {{ $product->name }}</h1>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-700 text-sm">
            <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.shop.products.update', $product) }}" enctype="multipart/form-data"
          x-data="{ productType: '{{ old('type', $product->type->value) }}' }">
        @csrf
        @method('PUT')
        @include('shop::admin.products._form')
    </form>
</x-layouts.admin>

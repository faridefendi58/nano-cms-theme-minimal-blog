@props([
    'value' => 0,
    'label' => '',
    'color' => 'indigo',
])

<div class="rounded-2xl bg-white p-6 shadow">
    <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
    <p class="mt-2 text-3xl font-bold text-{{ $color }}-600">{{ $value }}</p>
    @isset($sub)
        <p class="mt-1 text-xs text-gray-400">{{ $sub }}</p>
    @endisset
</div>

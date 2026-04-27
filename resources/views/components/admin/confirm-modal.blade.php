{{--
    Confirm-action modal component (Alpine.js).

    Usage:
    <x-admin.confirm-modal
        id="delete-user-1"
        title="Delete User"
        message="This action cannot be undone."
        action="/admin/users/1"
        method="DELETE"
        confirm-label="Delete"
        danger
    >
        <button @click="$dispatch('open-modal', 'delete-user-1')">Delete</button>
    </x-admin.confirm-modal>
--}}

@props([
    'id'           => 'modal',
    'title'        => 'Are you sure?',
    'message'      => '',
    'action'       => '#',
    'method'       => 'DELETE',
    'confirmLabel' => 'Confirm',
    'danger'       => false,
])

<div x-data="{ open: false }" @open-modal.window="if($event.detail === '{{ $id }}') open = true">
    {{-- Trigger slot --}}
    {{ $slot }}

    {{-- Modal overlay --}}
    <div
        x-show="open"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        @keydown.escape.window="open = false"
    >
        <div
            x-show="open"
            x-transition
            @click.stop
            class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl"
        >
            <h3 class="text-base font-semibold text-gray-900">{{ $title }}</h3>

            @if ($message)
                <p class="mt-2 text-sm text-gray-600">{{ $message }}</p>
            @endif

            <div class="mt-6 flex justify-end gap-3">
                <button
                    @click="open = false"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Cancel
                </button>

                <form method="POST" action="{{ $action }}">
                    @csrf
                    @if (! in_array(strtoupper($method), ['GET', 'POST']))
                        @method($method)
                    @endif
                    <button
                        type="submit"
                        @class([
                            'rounded-lg px-4 py-2 text-sm font-semibold text-white',
                            'bg-red-600 hover:bg-red-700'       => $danger,
                            'bg-indigo-600 hover:bg-indigo-700' => ! $danger,
                        ])
                    >
                        {{ $confirmLabel }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

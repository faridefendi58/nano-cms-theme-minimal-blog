{{--
    Reusable confirmation dialog driven by a global Alpine.js window event.

    Usage — place this component once in a layout (e.g. admin.blade.php):
        <x-confirm-dialog />

    Trigger from any button / link by dispatching the `confirm-action` event:
        <button
            type="button"
            @click="$dispatch('confirm-action', {
                title:   'Are you sure?',
                message: 'This action cannot be undone.',
                formId:  'my-form-id',
            })"
        >Delete</button>
        <form id="my-form-id" method="POST" action="…"> @csrf </form>

    Optional extra payload keys:
        confirmText  – label for the confirm button  (default: "Confirm")
        cancelText   – label for the cancel button   (default: "Cancel")
        variant      – colour variant for the confirm button: "danger" | "warning" | "primary" (default: "primary")
--}}

<div
    x-data="{
        show:        false,
        title:       '',
        message:     '',
        formId:      '',
        confirmText: 'Confirm',
        cancelText:  'Cancel',
        variant:     'primary',

        open(detail) {
            this.title       = detail.title       ?? 'Are you sure?';
            this.message     = detail.message     ?? '';
            this.formId      = detail.formId      ?? '';
            this.confirmText = detail.confirmText ?? 'Confirm';
            this.cancelText  = detail.cancelText  ?? 'Cancel';
            this.variant     = detail.variant     ?? 'primary';
            this.show = true;
        },

        close() {
            this.show = false;
        },

        confirm() {
            if (this.formId) {
                const form = document.getElementById(this.formId);
                if (form) form.submit();
            }
            this.close();
        },
    }"
    @confirm-action.window="open($event.detail)"
    @keydown.escape.window="close()"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    :aria-labelledby="'confirm-title-' + formId"
>
    {{-- Backdrop --}}
    <div
        class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="close()"
    ></div>

    {{-- Dialog panel --}}
    <div
        class="relative z-10 w-full max-w-md rounded-2xl bg-white p-6 shadow-xl"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.stop
    >
        {{-- Icon --}}
        <div class="flex items-start gap-4">
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full"
                :class="{
                    'bg-red-100':    variant === 'danger',
                    'bg-amber-100':  variant === 'warning',
                    'bg-indigo-100': variant === 'primary',
                }"
            >
                {{-- Danger: exclamation --}}
                <svg
                    x-show="variant === 'danger'"
                    class="h-5 w-5 text-red-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71
                             3.86a2 2 0 00-3.42 0z"/>
                </svg>
                {{-- Warning: bell --}}
                <svg
                    x-show="variant === 'warning'"
                    class="h-5 w-5 text-amber-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12
                             0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                {{-- Primary: question mark --}}
                <svg
                    x-show="variant === 'primary'"
                    class="h-5 w-5 text-indigo-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278
                             2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0
                             11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <div class="min-w-0 flex-1">
                <h3
                    class="text-base font-semibold text-gray-900"
                    :id="'confirm-title-' + formId"
                    x-text="title"
                ></h3>
                <p
                    class="mt-1 text-sm text-gray-500"
                    x-text="message"
                    x-show="message !== ''"
                ></p>
            </div>
        </div>

        {{-- Actions --}}
        <div class="mt-5 flex justify-end gap-2">
            <button
                type="button"
                @click="close()"
                class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium
                       text-gray-600 hover:bg-gray-50 transition"
                x-text="cancelText"
            ></button>
            <button
                type="button"
                @click="confirm()"
                class="rounded-lg px-4 py-2 text-sm font-semibold text-white transition"
                :class="{
                    'bg-red-600 hover:bg-red-700':       variant === 'danger',
                    'bg-amber-500 hover:bg-amber-600':   variant === 'warning',
                    'bg-indigo-600 hover:bg-indigo-700': variant === 'primary',
                }"
                x-text="confirmText"
            ></button>
        </div>
    </div>
</div>

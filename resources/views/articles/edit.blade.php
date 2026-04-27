<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Edit Article') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl bg-white p-8 shadow">

                <form method="POST" action="{{ route('articles.update', $article) }}">
                    @csrf
                    @method('PUT')

                    @include('articles._form')

                    <div class="mt-8 flex items-center justify-end gap-4">
                        <a href="{{ route('articles.show', $article) }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                        <x-primary-button>{{ __('Update Article') }}</x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>

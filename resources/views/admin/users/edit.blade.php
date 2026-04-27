<x-layouts.admin :title="'Edit User: ' . $user->name">

    <div class="mx-auto max-w-lg">
        <div class="overflow-hidden rounded-2xl bg-white p-8 shadow">

            <div class="mb-6">
                <p class="text-sm font-medium text-gray-800">{{ $user->name }}</p>
                <p class="text-xs text-gray-400">{{ $user->email }}</p>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PATCH')

                {{-- Role --}}
                <div class="mb-5">
                    <x-input-label for="role" :value="__('Role')" />
                    <select
                        id="role"
                        name="role"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        @foreach (['guest', 'member', 'author', 'admin'] as $r)
                            <option value="{{ $r }}" @selected(old('role', $user->role->value) === $r)>
                                {{ ucfirst($r) }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>

                {{-- Membership status --}}
                <div class="mb-8">
                    <x-input-label for="membership_status" :value="__('Membership Status')" />
                    <select
                        id="membership_status"
                        name="membership_status"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        @foreach (['inactive', 'active'] as $s)
                            <option value="{{ $s }}" @selected(old('membership_status', $user->membership_status->value) === $s)>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('membership_status')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-4">
                    <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                    <x-primary-button>Save Changes</x-primary-button>
                </div>
            </form>
        </div>
    </div>

</x-layouts.admin>

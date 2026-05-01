<x-layouts.admin title="New User">

    <div class="mx-auto max-w-2xl">

        {{-- Page header --}}
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900">New User</h1>
                <p class="mt-0.5 text-sm text-gray-500">Create a new account manually.</p>
            </div>
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-1.5 text-sm text-gray-500 hover:text-gray-700">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Users
            </a>
        </div>

        @if (session('error'))
            <div class="mb-5 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            {{-- ── Account info ─────────────────────────────────────────── --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-sm font-semibold text-gray-900">Account Info</h3>
                    <p class="mt-0.5 text-xs text-gray-400">Basic identity for the new account.</p>
                </div>
                <div class="divide-y divide-gray-50 px-6">

                    {{-- Name --}}
                    <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                            <p class="mt-0.5 text-xs text-gray-400">Full name displayed in the admin.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                autofocus
                                required
                                autocomplete="name"
                                class="block w-full rounded-lg border-gray-300 bg-white text-sm text-gray-900
                                       shadow-sm focus:border-indigo-400 focus:ring-indigo-400
                                       @error('name') border-red-400 @enderror"
                            >
                            @error('name')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <p class="mt-0.5 text-xs text-gray-400">Must be unique across all users.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                class="block w-full rounded-lg border-gray-300 bg-white text-sm text-gray-900
                                       shadow-sm focus:border-indigo-400 focus:ring-indigo-400
                                       @error('email') border-red-400 @enderror"
                            >
                            @error('email')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                </div>
            </div>

            {{-- ── Security ─────────────────────────────────────────────── --}}
            <div class="mt-5 overflow-hidden rounded-2xl bg-white shadow">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-sm font-semibold text-gray-900">Password</h3>
                    <p class="mt-0.5 text-xs text-gray-400">The user can change this after signing in.</p>
                </div>
                <div class="divide-y divide-gray-50 px-6">

                    {{-- Password --}}
                    <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                            <p class="mt-0.5 text-xs text-gray-400">At least 8 characters.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="block w-full rounded-lg border-gray-300 bg-white text-sm text-gray-900
                                       shadow-sm focus:border-indigo-400 focus:ring-indigo-400
                                       @error('password') border-red-400 @enderror"
                            >
                            @error('password')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Confirm password --}}
                    <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                                Confirm Password
                            </label>
                        </div>
                        <div class="sm:col-span-2">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                class="block w-full rounded-lg border-gray-300 bg-white text-sm text-gray-900
                                       shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                            >
                        </div>
                    </div>

                </div>
            </div>

            {{-- ── Access ───────────────────────────────────────────────── --}}
            <div class="mt-5 overflow-hidden rounded-2xl bg-white shadow">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-sm font-semibold text-gray-900">Access</h3>
                    <p class="mt-0.5 text-xs text-gray-400">Controls what this user can do on the platform.</p>
                </div>
                <div class="divide-y divide-gray-50 px-6">

                    {{-- Role --}}
                    <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                            <p class="mt-0.5 text-xs text-gray-400">Determines admin/content permissions.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <select
                                id="role"
                                name="role"
                                class="block w-full rounded-lg border-gray-300 bg-white text-sm text-gray-900
                                       shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                            >
                                @foreach (['guest', 'member', 'author', 'admin'] as $r)
                                    <option value="{{ $r }}" @selected(old('role', 'member') === $r)>
                                        {{ ucfirst($r) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Membership status --}}
                    <div class="grid grid-cols-1 gap-2 py-5 sm:grid-cols-3 sm:gap-6">
                        <div>
                            <label for="membership_status" class="block text-sm font-medium text-gray-700">
                                Membership
                            </label>
                            <p class="mt-0.5 text-xs text-gray-400">Active members get premium content access.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <select
                                id="membership_status"
                                name="membership_status"
                                class="block w-full rounded-lg border-gray-300 bg-white text-sm text-gray-900
                                       shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                            >
                                @foreach (['inactive', 'active'] as $s)
                                    <option value="{{ $s }}" @selected(old('membership_status', 'inactive') === $s)>
                                        {{ ucfirst($s) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('membership_status')
                                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                </div>
            </div>

            {{-- Actions --}}
            <div class="mt-6 flex items-center justify-end gap-3">
                <a href="{{ route('admin.users.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white
                               hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Create User
                </button>
            </div>

        </form>
    </div>

</x-layouts.admin>

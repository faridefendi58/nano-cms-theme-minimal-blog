<x-app-layout>

    {{-- =========================================================
         PAGE HERO
         ========================================================= --}}
    <div class="bg-gray-50 dark:bg-gradient-to-r dark:from-gray-950 dark:to-gray-900 border-b border-gray-200 dark:border-white/5 pt-24 pb-7">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                {{-- Avatar initials --}}
                <div class="flex-shrink-0 w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-gray-950 text-2xl font-bold shadow-lg shadow-amber-500/25">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h1>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-200 dark:bg-white/10 text-gray-600 dark:text-gray-300 border border-gray-300 dark:border-white/10">
                            {{ ucfirst($user->role->value) }}
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-500 truncate max-w-xs">{{ $user->email }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        {{-- =========================================================
             PROFILE INFORMATION
             ========================================================= --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-white/5">
                <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">Profile Information</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                    Update your account name and email address.
                </p>
            </div>
            <div class="px-6 py-6">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        {{-- =========================================================
             CHANGE PASSWORD
             ========================================================= --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-white/5">
                <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">Change Password</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                    Use a strong, unique password to keep your account secure.
                </p>
            </div>
            <div class="px-6 py-6">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        {{-- =========================================================
             DANGER ZONE
             ========================================================= --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-red-200 dark:border-red-500/15 overflow-hidden">
            <div class="px-6 py-4 border-b border-red-200 dark:border-red-500/15">
                <h2 class="text-base font-semibold text-red-600 dark:text-red-400">Danger Zone</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                    Permanently delete your account and all associated data.
                </p>
            </div>
            <div class="px-6 py-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</x-app-layout>

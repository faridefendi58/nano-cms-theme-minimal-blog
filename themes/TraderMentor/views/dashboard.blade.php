<x-app-layout>

    @php
        $membership    ??= null;
        $recentArticles ??= collect();
    @endphp

    {{-- =========================================================
         PAGE HERO — welcome banner
         ========================================================= --}}
    <div class="bg-gray-50 dark:bg-gradient-to-r dark:from-gray-950 dark:to-gray-900 border-b border-gray-200 dark:border-white/5 pt-24 pb-7">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <p class="text-xs font-semibold text-amber-500 dark:text-amber-400 uppercase tracking-widest mb-1">Welcome back</p>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">{{ auth()->user()->name }}</h1>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    {{-- Role badge --}}
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 dark:bg-white/10 text-gray-600 dark:text-gray-300 border border-gray-300 dark:border-white/10">
                        {{ ucfirst(auth()->user()->role->value) }}
                    </span>
                    {{-- Membership status badge --}}
                    @if (auth()->user()->hasActiveMembership())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border border-emerald-300 dark:border-emerald-500/25">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-pulse"></span>
                            Active Member
                        </span>
                    @elseif ($membership && $membership->isPending())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 dark:bg-amber-500/15 text-amber-700 dark:text-amber-400 border border-amber-300 dark:border-amber-500/25">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 dark:bg-amber-400 animate-pulse"></span>
                            Pending Approval
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 dark:bg-gray-500/15 text-gray-500 dark:text-gray-400 border border-gray-300 dark:border-gray-500/20">
                            No Membership
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        {{-- =========================================================
             FLASH MESSAGES
             ========================================================= --}}
        @foreach (['success', 'error'] as $flash)
            @if (session($flash))
                <div @class([
                    'rounded-xl px-4 py-3 text-sm font-medium border',
                    'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' => $flash === 'success',
                    'bg-red-500/10 text-red-400 border-red-500/20'             => $flash === 'error',
                ])>{{ session($flash) }}</div>
            @endif
        @endforeach

        {{-- =========================================================
             STAT CARDS
             ========================================================= --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            {{-- Membership --}}
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 p-5">
                <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">Membership</p>
                @if (auth()->user()->hasActiveMembership())
                    <p class="text-xl font-bold text-emerald-500">Active</p>
                    @if ($membership?->end_date)
                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                            Expires {{ $membership->end_date->format('M j, Y') }}
                        </p>
                    @endif
                @elseif ($membership && $membership->isPending())
                    <p class="text-xl font-bold text-amber-500">Pending Review</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Payment under review</p>
                @else
                    <p class="text-xl font-bold text-gray-400 dark:text-gray-500">Inactive</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Subscribe for premium content</p>
                @endif
            </div>

            {{-- Role --}}
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 p-5">
                <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">Account Role</p>
                <p class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ ucfirst(auth()->user()->role->value) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                    @if (auth()->user()->isAdmin()) Full platform access
                    @elseif (auth()->user()->isAuthor()) Can write &amp; publish articles
                    @elseif (auth()->user()->isMember()) Member content access
                    @else Free articles only
                    @endif
                </p>
            </div>

            {{-- Member since --}}
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 p-5">
                <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">Member Since</p>
                <p class="text-xl font-bold text-gray-900 dark:text-gray-100">
                    {{ auth()->user()->created_at->format('M j, Y') }}
                </p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                    {{ auth()->user()->created_at->diffForHumans() }}
                </p>
            </div>

        </div>

        {{-- =========================================================
             QUICK ACTIONS
             ========================================================= --}}
        <div>
            <h2 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-4">Quick Actions</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">

                @if (Route::has('articles.index'))
                <a href="{{ route('articles.index') }}"
                   class="group flex flex-col items-center justify-center gap-2 rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 p-5 text-center hover:border-amber-500/40 dark:hover:border-amber-500/30 hover:shadow-md hover:shadow-amber-500/5 transition-all">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-500 group-hover:bg-amber-500/20 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Browse Articles</span>
                </a>
                @endif

                @if (Route::has('membership.show'))
                <a href="{{ route('membership.show') }}"
                   class="group flex flex-col items-center justify-center gap-2 rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 p-5 text-center hover:border-amber-500/40 dark:hover:border-amber-500/30 hover:shadow-md hover:shadow-amber-500/5 transition-all">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-500 group-hover:bg-amber-500/20 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Membership</span>
                </a>
                @endif

                <a href="{{ route('profile.edit') }}"
                   class="group flex flex-col items-center justify-center gap-2 rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 p-5 text-center hover:border-amber-500/40 dark:hover:border-amber-500/30 hover:shadow-md hover:shadow-amber-500/5 transition-all">
                    <div class="w-11 h-11 rounded-xl bg-amber-500/10 flex items-center justify-center text-amber-500 group-hover:bg-amber-500/20 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Edit Profile</span>
                </a>

                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="group flex flex-col items-center justify-center gap-2 rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 p-5 text-center hover:border-orange-500/40 dark:hover:border-orange-500/30 hover:shadow-md hover:shadow-orange-500/5 transition-all">
                        <div class="w-11 h-11 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-500 group-hover:bg-orange-500/20 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Admin Panel</span>
                    </a>
                @elseif (auth()->user()->isAuthor() && Route::has('admin.articles.create'))
                    <a href="{{ route('admin.articles.create') }}"
                       class="group flex flex-col items-center justify-center gap-2 rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 p-5 text-center hover:border-orange-500/40 dark:hover:border-orange-500/30 hover:shadow-md hover:shadow-orange-500/5 transition-all">
                        <div class="w-11 h-11 rounded-xl bg-orange-500/10 flex items-center justify-center text-orange-500 group-hover:bg-orange-500/20 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Write Article</span>
                    </a>
                @elseif (!auth()->user()->hasActiveMembership() && !($membership && $membership->isPending()) && Route::has('membership.create'))
                    <a href="{{ route('membership.create') }}"
                       class="group flex flex-col items-center justify-center gap-2 rounded-2xl bg-gradient-to-br from-amber-500/10 to-orange-500/10 border border-amber-500/20 p-5 text-center hover:border-amber-500/50 hover:shadow-md hover:shadow-amber-500/5 transition-all">
                        <div class="w-11 h-11 rounded-xl bg-amber-500/20 flex items-center justify-center text-amber-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-amber-600 dark:text-amber-400">Get Premium</span>
                    </a>
                @else
                    <div class="flex flex-col items-center justify-center gap-2 rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 p-5 text-center">
                        <div class="w-11 h-11 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">Premium Access</span>
                    </div>
                @endif

            </div>
        </div>

        {{-- =========================================================
             LATEST ARTICLES
             ========================================================= --}}
        @if ($recentArticles->isNotEmpty() && Route::has('articles.index'))
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-widest">
                        Latest Articles
                    </h2>
                    <a href="{{ route('articles.index') }}"
                       class="text-xs font-medium text-amber-500 hover:text-amber-400 transition-colors">
                        View all →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($recentArticles as $article)
                        <a href="{{ route('articles.show', $article) }}"
                           class="group flex flex-col rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 p-5 hover:border-amber-500/40 dark:hover:border-amber-500/30 hover:shadow-md hover:shadow-amber-500/5 transition-all">
                            @if ($article->is_premium)
                                <span class="self-start mb-3 inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                                    ★ Premium
                                </span>
                            @else
                                <span class="self-start mb-3 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-gray-400">
                                    Free
                                </span>
                            @endif

                            <h3 class="font-semibold text-gray-900 dark:text-gray-100 group-hover:text-amber-500 transition-colors leading-snug line-clamp-2 mb-2">
                                {{ $article->title }}
                            </h3>

                            @if ($article->excerpt)
                                <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 flex-1 mb-3">
                                    {{ $article->excerpt }}
                                </p>
                            @else
                                <div class="flex-1"></div>
                            @endif

                            <div class="flex items-center justify-between pt-3 border-t border-gray-100 dark:border-white/5 mt-auto">
                                <span class="text-xs text-gray-400">{{ $article->author->name }}</span>
                                <span class="text-xs text-gray-400">
                                    {{ $article->published_at?->format('M j, Y') }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-app-layout>

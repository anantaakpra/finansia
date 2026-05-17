<nav x-data="{ open: false, profileOpen: false }"
     class="sticky top-0 z-50 border-b border-white/10 bg-[#0B1020]/80 backdrop-blur-2xl">

    <div class="w-full px-4 sm:px-6 lg:px-8">

        <div class="relative flex items-center h-16">

            <!-- LEFT: Logo -->
            <div class="absolute left-0 flex items-center">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3">

                    <x-application-logo class="h-10 w-auto" />

                    <div class="hidden sm:block leading-tight">
                        <h1 class="text-white font-bold text-lg tracking-wide">
                            FINANSIA
                        </h1>

                        <p class="text-[11px] text-gray-400">
                            Personal Finance
                        </p>
                    </div>
                </a>
            </div>

            <!-- CENTER: Desktop Menu -->
            <div class="hidden md:flex items-center gap-2 mx-auto">

                <a href="{{ route('dashboard') }}"
                   class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200
                   {{ request()->routeIs('dashboard')
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                        : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                    Dashboard
                </a>

                <a href="{{ route('categories.index') }}"
                   class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200
                   {{ request()->routeIs('categories.*')
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                        : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                    Kategori
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="px-4 py-2 rounded-xl text-sm font-medium transition-all duration-200
                   {{ request()->routeIs('transactions.*')
                        ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                        : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                    Transaksi
                </a>

            </div>

            <!-- RIGHT: Profile Dropdown -->
            <div class="absolute right-0 hidden md:flex items-center">

                <div class="relative">

                    <button @click="profileOpen = ! profileOpen"
                            class="flex items-center gap-3 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 px-3 py-2 transition">

                        <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>

                        <div class="hidden lg:block text-left leading-tight">
                            <p class="text-sm font-semibold text-white">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-xs text-gray-400">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <svg class="w-4 h-4 text-gray-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M19 9l-7 7-7-7" />
                        </svg>

                    </button>

                    <div x-show="profileOpen"
                         @click.away="profileOpen = false"
                         x-transition
                         class="absolute right-0 mt-3 w-64 rounded-3xl border border-white/10 bg-[#0B1020]/95 backdrop-blur-2xl shadow-2xl overflow-hidden">

                        <div class="p-4 border-b border-white/10">
                            <div class="flex items-center gap-3">

                                <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-lg">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>

                                <div>
                                    <p class="text-sm font-semibold text-white">
                                        {{ Auth::user()->name }}
                                    </p>

                                    <p class="text-xs text-gray-400">
                                        {{ Auth::user()->email }}
                                    </p>
                                </div>

                            </div>
                        </div>

                        <div class="p-2">

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm text-gray-300 hover:bg-white/10 hover:text-white transition">
                                👤
                                <span>Edit Profile</span>
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit"
                                        class="w-full flex items-center gap-3 rounded-2xl px-4 py-3 text-sm text-red-300 hover:bg-red-500/15 transition">
                                    🚪
                                    <span>Logout</span>
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Mobile Header Profile Button -->
            <div class="ml-auto md:hidden">
                <button @click="open = ! open"
                        class="flex items-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-3 py-2 text-white">
                    <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-sm font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <svg class="h-5 w-5"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

        </div>

    </div>

    <!-- Mobile Dropdown -->
    <div x-show="open"
         x-transition
         class="md:hidden border-t border-white/10 bg-[#0B1020]/95 backdrop-blur-2xl">

        <div class="px-4 py-4 space-y-3">

            <div class="flex items-center gap-3 rounded-2xl bg-white/5 border border-white/10 px-4 py-3">
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div>
                    <p class="text-sm font-semibold text-white">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="text-xs text-gray-400">
                        {{ Auth::user()->email }}
                    </p>
                </div>
            </div>

            <a href="{{ route('dashboard') }}"
               class="block px-4 py-3 rounded-2xl text-white bg-white/5 hover:bg-white/10">
                Dashboard
            </a>

            <a href="{{ route('categories.index') }}"
               class="block px-4 py-3 rounded-2xl text-white bg-white/5 hover:bg-white/10">
                Kategori
            </a>

            <a href="{{ route('transactions.index') }}"
               class="block px-4 py-3 rounded-2xl text-white bg-white/5 hover:bg-white/10">
                Transaksi
            </a>

            <a href="{{ route('profile.edit') }}"
               class="block px-4 py-3 rounded-2xl text-white bg-white/5 hover:bg-white/10">
                Edit Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="w-full text-left px-4 py-3 rounded-2xl bg-red-500/15 text-red-300">
                    Logout
                </button>
            </form>

        </div>

    </div>

    <!-- Bottom Navigation Mobile -->
    <div class="fixed bottom-4 left-1/2 z-50 w-[92%] max-w-md -translate-x-1/2 md:hidden">

        <div class="flex items-center justify-around rounded-[2rem]
                    border border-white/10
                    bg-[#0B1020]/85
                    backdrop-blur-2xl
                    px-3 py-3
                    shadow-2xl shadow-blue-500/10">

            <a href="{{ route('dashboard') }}"
               class="flex flex-col items-center gap-1 rounded-2xl px-3 py-2 text-xs transition
               {{ request()->routeIs('dashboard')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                    : 'text-gray-400 hover:text-white' }}">
                <span class="text-lg">⌂</span>
                Dashboard
            </a>

            <a href="{{ route('categories.index') }}"
               class="flex flex-col items-center gap-1 rounded-2xl px-3 py-2 text-xs transition
               {{ request()->routeIs('categories.*')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                    : 'text-gray-400 hover:text-white' }}">
                <span class="text-lg">📂</span>
                Kategori
            </a>

            <a href="{{ route('transactions.create') }}"
               class="flex flex-col items-center gap-1 -mt-8 rounded-full bg-blue-600 text-white px-5 py-4 shadow-lg shadow-blue-600/30 transition hover:bg-blue-500">
                <span class="text-2xl leading-none">＋</span>
            </a>

            <a href="{{ route('transactions.index') }}"
               class="flex flex-col items-center gap-1 rounded-2xl px-3 py-2 text-xs transition
               {{ request()->routeIs('transactions.*')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                    : 'text-gray-400 hover:text-white' }}">
                <span class="text-lg">💳</span>
                Transaksi
            </a>

            <a href="{{ route('profile.edit') }}"
               class="flex flex-col items-center gap-1 rounded-2xl px-3 py-2 text-xs transition
               {{ request()->routeIs('profile.edit')
                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30'
                    : 'text-gray-400 hover:text-white' }}">
                <span class="text-lg">👤</span>
                Profile
            </a>

        </div>

    </div>

</nav>
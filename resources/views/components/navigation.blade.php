<header class="bg-base-300 sticky top-0 z-40">
    <div class="navbar container mx-auto px-4 lg:px-8">
        <div class="navbar-start">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-lg font-bold tracking-tight">
                <span class="inline-flex items-center justify-center size-9 rounded-lg bg-primary text-primary-content">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7a2 2 0 0 1 2-2" />
                    </svg>
                </span>
                <span>{{ config('app.name', 'Ticketing App') }}</span>
            </a>
        </div>

        <div class="navbar-center hidden md:flex">
            <ul class="menu menu-horizontal px-1 gap-1 font-medium">
                <li>
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active font-semibold' : '' }}">
                        Beranda
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}#daftar-event">Event</a>
                </li>
            </ul>
        </div>

        <div class="navbar-end gap-2">
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm">Dashboard Admin</a>
                @endif

                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost btn-sm gap-1.5">
                        <span>{{ auth()->user()->name }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </div>
                    <ul tabindex="0" class="dropdown-content menu bg-base-100 rounded-box z-50 w-48 p-2 shadow-md border border-base-200 mt-2">
                        <li>
                            <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                                Profil Saya
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" class="w-full text-left text-error">
                                    Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endif
            @endauth
        </div>
    </div>
</header>

<x-layouts.app>
    <x-slot name="title">{{ config('app.name', 'Ticketing App') }} - Temukan & Pesan Tiket Event</x-slot>

    <!-- Hero Section -->
    <section class="bg-base-100 border-b border-base-200">
        <div class="container mx-auto px-4 lg:px-8 py-12 lg:py-16">
            <div class="max-w-3xl mx-auto text-center space-y-5">
                <span class="badge badge-primary badge-soft font-medium px-3 py-3">Platform Tiket Event Terpercaya</span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight leading-tight">
                    Temukan &amp; Pesan Tiket Event Favoritmu dengan Mudah
                </h1>
                <p class="text-base-content/70 text-base sm:text-lg">
                    Konser musik, pameran seni, festival kuliner, hingga seminar inspiratif. Pilih event yang kamu suka dan amankan tiketmu sekarang.
                </p>

                <!-- Search Form -->
                <form action="{{ route('home') }}#daftar-event" method="GET" class="pt-2">
                    @if (request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="join w-full max-w-xl mx-auto shadow-xs">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama event atau lokasi..."
                            class="input input-bordered join-item w-full bg-base-100"
                        />
                        <button type="submit" class="btn btn-primary join-item px-6">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Event Listing Section -->
    <section id="daftar-event" class="container mx-auto px-4 lg:px-8 py-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-2xl font-bold">Daftar Event</h2>
                <p class="text-sm text-base-content/60">Pilih event menarik yang sedang tersedia</p>
            </div>

            <!-- Category Filter -->
            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('home', array_filter(['search' => request('search')])) }}#daftar-event"
                    class="btn btn-sm {{ !request('kategori') ? 'btn-primary' : 'btn-outline border-base-300' }}"
                >
                    Semua
                </a>
                @foreach ($categories as $category)
                    <a
                        href="{{ route('home', array_filter(['kategori' => $category->id, 'search' => request('search')])) }}#daftar-event"
                        class="btn btn-sm {{ (string) request('kategori') === (string) $category->id ? 'btn-primary' : 'btn-outline border-base-300' }}"
                    >
                        {{ $category->nama }}
                    </a>
                @endforeach
            </div>
        </div>

        @if (request('search') || request('kategori'))
            <div class="mb-6 flex items-center justify-between bg-base-100 border border-base-200 rounded-box px-4 py-3 text-sm">
                <span>
                    Menampilkan {{ $events->count() }} event
                    @if (request('search'))
                        untuk pencarian <strong>"{{ request('search') }}"</strong>
                    @endif
                </span>
                <a href="{{ route('home') }}#daftar-event" class="link link-primary font-medium">Reset filter</a>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($events as $event)
                @php
                    $minPrice = $event->tikets->min('harga');
                    $totalStock = $event->tikets->sum('stok');
                    $hasImage = $event->gambar && file_exists(public_path('storage/' . $event->gambar));
                @endphp
                <div class="card bg-base-100 shadow-sm border border-base-200 hover:shadow-md transition-shadow overflow-hidden">
                    <figure class="h-48 bg-base-200 relative">
                        @if ($hasImage)
                            <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->judul }}" class="w-full h-full object-cover" />
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-primary/10 to-secondary/10 text-base-content/40">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-12 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7a2 2 0 0 1 2-2" />
                                </svg>
                                <span class="text-xs font-medium uppercase tracking-wider">{{ $event->kategori->nama ?? 'Event' }}</span>
                            </div>
                        @endif
                        @if ($event->kategori)
                            <span class="badge badge-primary badge-sm absolute top-3 left-3">{{ $event->kategori->nama }}</span>
                        @endif
                    </figure>

                    <div class="card-body p-5">
                        <h3 class="card-title text-lg leading-snug">{{ $event->judul }}</h3>
                        <p class="text-sm text-base-content/70 line-clamp-2">{{ $event->deskripsi }}</p>

                        <div class="space-y-1.5 text-sm text-base-content/70 mt-2">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2" />
                                    <line x1="16" x2="16" y1="2" y2="6" />
                                    <line x1="8" x2="8" y1="2" y2="6" />
                                    <line x1="3" x2="21" y1="10" y2="10" />
                                </svg>
                                <span>{{ $event->tanggal_waktu?->translatedFormat('d M Y, H:i') ?? '-' }} WIB</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="size-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                <span>{{ $event->lokasi }}</span>
                            </div>
                        </div>

                        <div class="divider my-2"></div>

                        <div class="card-actions items-center justify-between">
                            <div>
                                <span class="text-xs text-base-content/60 block">Mulai dari</span>
                                @if (!is_null($minPrice))
                                    <span class="text-base font-bold text-primary">Rp {{ number_format($minPrice, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-sm font-semibold text-base-content/60">Segera Hadir</span>
                                @endif
                            </div>

                            @auth
                                @if ($totalStock > 0)
                                    <a href="#daftar-event" class="btn btn-primary btn-sm">Pesan Tiket</a>
                                @else
                                    <span class="badge badge-ghost">Tiket Habis</span>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk untuk Pesan</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="card bg-base-100 border border-base-200 shadow-xs p-10 text-center">
                        <div class="max-w-md mx-auto space-y-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-12 mx-auto text-base-content/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7a2 2 0 0 1 2-2" />
                            </svg>
                            <h3 class="text-lg font-semibold">Belum ada event tersedia</h3>
                            <p class="text-sm text-base-content/60">
                                Event yang sesuai dengan pencarian atau kategori belum tersedia saat ini.
                            </p>
                            @if (request('search') || request('kategori'))
                                <a href="{{ route('home') }}#daftar-event" class="btn btn-primary btn-sm">Lihat Semua Event</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </section>
</x-layouts.app>

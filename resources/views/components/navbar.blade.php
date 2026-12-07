@php
    $brandName = config('app.name', 'Toko Nusa');
    $cartCount = $cartCount ?? 2;
@endphp

<header class="sticky top-0 z-40 border-b border-hairline bg-surface">
    <div class="page-shell flex min-h-[4.5rem] items-center justify-between gap-4 py-2">
        <div class="flex items-center gap-7">
            <a href="{{ url('/') }}" class="inline-flex min-h-11 shrink-0 items-center font-display text-2xl font-bold tracking-tight text-ink transition hover:text-accent">
                {{ $brandName }}
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                <x-navlink :href="url('/')" :active="request()->is('/')">Beranda</x-navlink>
                <x-navlink :href="url('/products')" :active="request()->is('products*')">Produk</x-navlink>
                <x-navlink :href="url('/orders')" :active="request()->is('orders*')">Pesanan saya</x-navlink>
            </nav>
        </div>

        <div class="hidden items-center gap-2 lg:flex">
            <button
                type="button"
                data-theme-toggle
                aria-pressed="false"
                aria-label="Ganti ke tema gelap"
                class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-hairline bg-paper px-3.5 text-sm font-medium text-muted transition hover:border-control hover:text-ink"
            >
                <svg data-icon-moon class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M16.5 11.8A6.8 6.8 0 0 1 8.2 3.5a6.8 6.8 0 1 0 8.3 8.3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                </svg>
                <svg data-icon-sun class="hidden size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <circle cx="10" cy="10" r="3.5" stroke="currentColor" stroke-width="1.6" />
                    <path d="M10 2.2v2.1M10 15.7v2.1M2.2 10h2.1M15.7 10h2.1M4.5 4.5l1.5 1.5M14 14l1.5 1.5M15.5 4.5 14 6M6 14l-1.5 1.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" />
                </svg>
                <span data-theme-label>Gelap</span>
            </button>

            <a
                href="{{ url('/admin') }}"
                @class([
                    'inline-flex min-h-11 items-center rounded-lg border px-3.5 text-sm font-medium transition',
                    'border-accent bg-accent-soft font-semibold text-accent-soft-ink' => request()->is('admin*'),
                    'border-hairline bg-surface text-ink hover:border-control hover:bg-subtle' => ! request()->is('admin*'),
                ])
            >Panel admin</a>

            <a
                href="{{ url('/cart') }}"
                @class([
                    'inline-flex min-h-11 items-center gap-2 rounded-lg border px-3.5 text-sm font-medium transition',
                    'border-accent bg-accent-soft font-semibold text-accent-soft-ink' => request()->is('cart*'),
                    'border-hairline bg-surface text-ink hover:border-control hover:bg-subtle' => ! request()->is('cart*'),
                ])
            >
                <span>Keranjang</span>
                @if ($cartCount > 0)
                    <span class="inline-flex min-w-5 items-center justify-center rounded-sm bg-accent px-1.5 py-0.5 text-xs font-semibold tabular-nums text-on-accent" aria-label="{{ $cartCount }} barang di keranjang">{{ $cartCount }}</span>
                @endif
            </a>

            <a href="{{ url('/login') }}" class="inline-flex min-h-11 items-center rounded-lg px-3.5 text-sm font-medium text-ink transition hover:bg-subtle">
                Masuk
            </a>
            <a href="{{ url('/register') }}" class="btn-accent">
                Buat akun
            </a>
        </div>

        <div class="flex items-center gap-2 lg:hidden">
            <a
                href="{{ url('/cart') }}"
                class="inline-flex min-h-11 items-center gap-1.5 rounded-lg border border-hairline bg-paper px-3 text-sm font-medium text-ink hover:bg-subtle"
            >
                <span>Keranjang</span>
                @if ($cartCount > 0)
                    <span class="inline-flex min-w-5 items-center justify-center rounded-sm bg-accent px-1.5 py-0.5 text-xs font-semibold tabular-nums text-on-accent">{{ $cartCount }}</span>
                @endif
            </a>

            <button
                type="button"
                data-menu-toggle
                aria-controls="mobile-menu"
                aria-expanded="false"
                class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-control bg-surface px-3.5 text-sm font-semibold text-ink hover:bg-subtle"
            >
                <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M3 5.5h14M3 10h14M3 14.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" />
                </svg>
                <span>Menu</span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-hairline bg-surface lg:hidden">
        <nav class="page-shell flex flex-col gap-1.5 py-4" aria-label="Navigasi seluler">
            <x-navlink :href="url('/')" :active="request()->is('/')">Beranda</x-navlink>
            <x-navlink :href="url('/products')" :active="request()->is('products*')">Produk</x-navlink>
            <x-navlink :href="url('/orders')" :active="request()->is('orders*')">Pesanan saya</x-navlink>
            <x-navlink :href="url('/cart')" :active="request()->is('cart*')">
                Keranjang{{ $cartCount > 0 ? ' ('.$cartCount.')' : '' }}
            </x-navlink>
            <x-navlink :href="url('/admin')" :active="request()->is('admin*')">Panel admin</x-navlink>

            <div class="mt-2 flex items-center justify-between border-t border-hairline pt-3">
                <span class="text-sm text-muted">Tampilan warna</span>
                <button
                    type="button"
                    data-theme-toggle
                    aria-pressed="false"
                    aria-label="Ganti ke tema gelap"
                    class="inline-flex min-h-11 items-center gap-2 rounded-lg border border-control px-3.5 text-sm font-medium text-ink hover:bg-subtle"
                >
                    <svg data-icon-moon class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M16.5 11.8A6.8 6.8 0 0 1 8.2 3.5a6.8 6.8 0 1 0 8.3 8.3Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                    </svg>
                    <svg data-icon-sun class="hidden size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <circle cx="10" cy="10" r="3.5" stroke="currentColor" stroke-width="1.6" />
                        <path d="M10 2.2v2.1M10 15.7v2.1M2.2 10h2.1M15.7 10h2.1M4.5 4.5l1.5 1.5M14 14l1.5 1.5M15.5 4.5 14 6M6 14l-1.5 1.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" />
                    </svg>
                    <span data-theme-label>Gelap</span>
                </button>
            </div>

            <div class="mt-2 grid grid-cols-2 gap-3">
                <a href="{{ url('/login') }}" class="btn-secondary">Masuk</a>
                <a href="{{ url('/register') }}" class="btn-accent">Buat akun</a>
            </div>
        </nav>
    </div>
</header>

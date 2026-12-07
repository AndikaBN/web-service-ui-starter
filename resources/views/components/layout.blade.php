@props(['title' => config('app.name', 'Toko Nusa'), 'wide' => false])

@php
    $brandName = config('app.name', 'Toko Nusa');
@endphp

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('tokonusa-theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (saved === 'dark' || (!saved && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title }} | {{ $brandName }}</title>
</head>

<body class="flex min-h-dvh flex-col bg-paper text-ink">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <x-navbar />

    <main id="main-content" tabindex="-1" @class(['flex-1 pb-20 pt-8 sm:pt-12 focus:outline-none', 'page-shell-wide' => $wide, 'page-shell' => ! $wide])>
        <x-flash />
        {{ $slot }}
    </main>

    <footer class="border-t border-contrast-border bg-contrast text-on-contrast">
        <div @class(['py-12 sm:py-14', 'page-shell-wide' => $wide, 'page-shell' => ! $wide])>
            <div class="grid gap-8 sm:grid-cols-12 sm:items-end">
                <div class="sm:col-span-6">
                    <a href="{{ url('/') }}" class="font-display text-3xl font-bold tracking-tight text-on-contrast hover:text-accent-contrast">
                        {{ $brandName }}
                    </a>
                    <p class="mt-3 max-w-md text-sm leading-6 text-muted-contrast">
                        Toko kebutuhan harian untuk perlengkapan rumah, kerja, pakaian, dan olahraga.
                    </p>
                </div>

                <nav aria-label="Navigasi kaki halaman" class="flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium text-muted-contrast sm:col-span-6 sm:justify-end">
                    <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Beranda</a>
                    <a href="{{ url('/products') }}" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Katalog produk</a>
                    <a href="{{ url('/cart') }}" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Keranjang</a>
                    <a href="{{ url('/orders') }}" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Pesanan saya</a>
                    <a href="{{ url('/login') }}" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Masuk</a>
                    <a href="{{ url('/register') }}" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Daftar akun</a>
                </nav>
            </div>

            <div class="mt-10 flex flex-col gap-2 border-t border-contrast-border pt-6 text-xs text-muted-contrast sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ now()->year }} {{ $brandName }}.</p>
                <p>Pembayaran aman melalui Midtrans.</p>
            </div>
        </div>
    </footer>

    <dialog id="confirm-dialog" aria-labelledby="confirm-dialog-title" class="confirm-dialog m-auto w-[min(calc(100%-2rem),26rem)] rounded-xl border border-hairline bg-surface p-6 text-ink shadow-xl">
        <h2 id="confirm-dialog-title" data-confirm-title class="font-display text-xl font-bold text-ink">Konfirmasi tindakan</h2>
        <p data-confirm-message class="mt-3 text-sm leading-6 text-muted">Lanjutkan tindakan ini?</p>
        <div class="mt-6 flex flex-wrap justify-end gap-3">
            <button type="button" data-confirm-cancel class="btn-secondary">Batal</button>
            <button type="button" data-confirm-proceed class="btn-danger">Ya, lanjutkan</button>
        </div>
    </dialog>
</body>

</html>

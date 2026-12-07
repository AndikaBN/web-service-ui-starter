<x-layout title="Buat akun">
    <section class="mx-auto grid max-w-4xl gap-6 md:grid-cols-12 md:items-stretch">
        <div class="rounded-xl border border-hairline bg-surface p-6 sm:p-9 md:col-span-8">
            <h1 class="editorial-title text-ink">Buat akun baru</h1>
            <p class="mt-2 text-sm leading-6 text-muted">
                Isi data singkat di bawah ini untuk mulai berbelanja.
            </p>

            <form method="POST" action="{{ url('/register') }}" data-loading-text="Membuat akun..." class="mt-7 grid gap-5 sm:grid-cols-2">
                @csrf

                <div class="sm:col-span-2">
                    <label for="name" class="mb-1.5 block text-sm font-medium text-ink">Nama lengkap</label>
                    <input
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama penerima pesanan"
                        autocomplete="name"
                        required
                        class="field-input"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                        class="field-input"
                    >
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-2">
                        <label for="password" class="block text-sm font-medium text-ink">Kata sandi</label>
                        <button
                            type="button"
                            data-password-toggle
                            aria-controls="password"
                            aria-pressed="false"
                            class="inline-flex min-h-8 items-center rounded-sm px-2 text-xs font-semibold text-accent hover:underline"
                        >Tampilkan</button>
                    </div>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="new-password"
                        required
                        aria-describedby="password-help"
                        class="field-input"
                    >
                    <p id="password-help" class="mt-1.5 text-xs text-muted">Minimal 8 karakter.</p>
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-2">
                        <label for="password_confirmation" class="block text-sm font-medium text-ink">Ulangi kata sandi</label>
                        <button
                            type="button"
                            data-password-toggle
                            aria-controls="password_confirmation"
                            aria-pressed="false"
                            class="inline-flex min-h-8 items-center rounded-sm px-2 text-xs font-semibold text-accent hover:underline"
                        >Tampilkan</button>
                    </div>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                        class="field-input"
                    >
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="btn-accent w-full">
                        Daftar sekarang
                    </button>
                </div>
            </form>

            <p class="mt-6 border-t border-hairline pt-5 text-sm text-muted">
                Sudah punya akun?
                <a href="{{ url('/login') }}" class="font-semibold text-accent hover:underline">Masuk di sini</a>
            </p>
        </div>

        <aside class="flex flex-col justify-between rounded-xl border border-contrast-border bg-contrast p-6 text-on-contrast sm:p-8 md:col-span-4">
            <div>
                <p class="font-mono text-xs font-semibold text-accent-contrast">Pelanggan {{ config('app.name', 'Toko Nusa') }}</p>
                <h2 class="mt-3 font-display text-xl font-bold text-on-contrast">Langsung bisa belanja</h2>
                <p class="mt-3 text-sm leading-6 text-muted-contrast">
                    Setelah daftar, kamu bisa langsung pilih barang, atur alamat pengiriman, dan bayar pesananmu.
                </p>
            </div>
            <p class="mt-8 border-t border-contrast-border pt-4 text-xs text-muted-contrast">Email dipakai untuk informasi pesanan di {{ config('app.name', 'Toko Nusa') }}.</p>
        </aside>
    </section>
</x-layout>

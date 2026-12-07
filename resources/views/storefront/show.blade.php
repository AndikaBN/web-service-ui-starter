@php
    $categories = collect([
        'elektronik' => (object) ['name' => 'Elektronik', 'slug' => 'elektronik'],
        'fashion' => (object) ['name' => 'Fashion', 'slug' => 'fashion'],
        'rumah-dapur' => (object) ['name' => 'Rumah & Dapur', 'slug' => 'rumah-dapur'],
        'olahraga' => (object) ['name' => 'Olahraga', 'slug' => 'olahraga'],
    ]);

    $catalog = collect([
        (object) ['id' => 1, 'name' => 'Headphone Studio', 'slug' => 'headphone-studio', 'sku' => 'TN-ELE-001', 'price' => 425000, 'stock' => 24, 'description' => 'Headphone nyaman dengan bantalan telinga lembut dan suara jernih untuk bekerja maupun mendengarkan musik.', 'image_url' => null, 'category' => $categories['elektronik']],
        (object) ['id' => 2, 'name' => 'Tumbler Stainless', 'slug' => 'tumbler-stainless', 'sku' => 'TN-RUM-001', 'price' => 129000, 'stock' => 40, 'description' => 'Tumbler stainless dinding ganda yang menjaga suhu minuman panas hingga 8 jam dan dingin hingga 12 jam.', 'image_url' => null, 'category' => $categories['rumah-dapur']],
        (object) ['id' => 3, 'name' => 'Sneakers Harian', 'slug' => 'sneakers-harian', 'sku' => 'TN-FAS-002', 'price' => 549000, 'stock' => 18, 'description' => 'Sepatu ringan dengan sirkulasi udara baik dan sol karet tidak licin untuk dipakai aktivitas seharian.', 'image_url' => null, 'category' => $categories['fashion']],
        (object) ['id' => 4, 'name' => 'Matras Yoga', 'slug' => 'matras-yoga', 'sku' => 'TN-OLA-001', 'price' => 279000, 'stock' => 22, 'description' => 'Matras olahraga tebal 6mm dengan permukaan kesat dan tali pembawa.', 'image_url' => null, 'category' => $categories['olahraga']],
        (object) ['id' => 5, 'name' => 'Lampu Meja Minimalis', 'slug' => 'lampu-meja-minimalis', 'sku' => 'TN-ELE-002', 'price' => 185000, 'stock' => 35, 'description' => 'Lampu meja LED hemat daya dengan tiga tingkat kecerahan hangat untuk meja belajar.', 'image_url' => null, 'category' => $categories['elektronik']],
        (object) ['id' => 6, 'name' => 'Totebag Kanvas', 'slug' => 'totebag-kanvas', 'sku' => 'TN-FAS-001', 'price' => 89000, 'stock' => 48, 'description' => 'Tas kanvas tebal dengan sekat laptop 14 inci dan penutup kancing magnet.', 'image_url' => null, 'category' => $categories['fashion']],
        (object) ['id' => 7, 'name' => 'Set Cangkir Keramik', 'slug' => 'set-cangkir-keramik', 'sku' => 'TN-RUM-002', 'price' => 215000, 'stock' => 16, 'description' => 'Satu set berisi dua cangkir keramik 280ml untuk kopi atau teh.', 'image_url' => null, 'category' => $categories['rumah-dapur']],
        (object) ['id' => 8, 'name' => 'Botol Lari', 'slug' => 'botol-lari', 'sku' => 'TN-OLA-002', 'price' => 99000, 'stock' => 0, 'description' => 'Botol minum ringan 650ml dengan tutup cepat buka yang enak dibawa olahraga.', 'image_url' => null, 'category' => $categories['olahraga']],
    ]);

    $requestedSlug = request()->route('slug') ?? 'tumbler-stainless';
    $product = $product ?? ($catalog->firstWhere('slug', $requestedSlug) ?? $catalog->first());
    $relatedProducts = $relatedProducts ?? $catalog->where('category.slug', $product->category->slug)->where('slug', '!=', $product->slug)->values();
@endphp

<x-layout :title="$product->name">
    <nav aria-label="Breadcrumb" class="mb-6">
        <ol class="flex flex-wrap items-center gap-2 text-sm text-muted">
            <li><a href="{{ url('/') }}" class="inline-flex min-h-11 items-center hover:text-ink hover:underline">Beranda</a></li>
            <li aria-hidden="true">/</li>
            <li>
                <a href="{{ url('/products?category='.$product->category->slug) }}" class="inline-flex min-h-11 items-center hover:text-ink hover:underline">
                    {{ $product->category->name }}
                </a>
            </li>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-semibold text-ink">{{ $product->name }}</li>
        </ol>
    </nav>

    <section class="grid gap-8 lg:grid-cols-12 lg:items-start">
        <div class="lg:col-span-6">
            <div class="aspect-square w-full overflow-hidden rounded-xl border border-hairline bg-surface">
                @if (! empty($product->image_url))
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        width="800"
                        height="800"
                        fetchpriority="high"
                        decoding="async"
                        class="size-full object-cover"
                    >
                @else
                    <x-product-placeholder :product="$product" />
                @endif
            </div>
        </div>

        <div class="space-y-6 lg:col-span-6">
            <div class="rounded-xl border border-hairline bg-surface p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ url('/products?category='.$product->category->slug) }}" class="text-sm font-semibold text-accent hover:underline">
                        {{ $product->category->name }}
                    </a>
                    @if ($product->sku)
                        <span class="rounded-sm bg-subtle px-2.5 py-1 font-mono text-xs font-medium tabular-nums text-subtle-muted">SKU {{ $product->sku }}</span>
                    @endif
                </div>

                <h1 class="editorial-title mt-3 text-ink">{{ $product->name }}</h1>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-y border-hairline py-4">
                    <p class="font-display text-3xl font-bold tabular-nums text-ink">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    @if ($product->stock > 0)
                        <span class="inline-flex items-center gap-2 rounded-sm border border-success-border bg-success-bg px-3 py-1 text-xs font-semibold text-success-ink">
                            <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                            Stok tersedia: {{ $product->stock }} unit
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-sm border border-danger-border bg-danger-bg px-3 py-1 text-xs font-semibold text-danger-ink">
                            <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
                            Stok sedang habis
                        </span>
                    @endif
                </div>

                <div class="mt-5">
                    <h2 class="text-sm font-semibold text-ink">Deskripsi produk</h2>
                    <p class="mt-2 max-w-prose whitespace-pre-line text-base leading-7 text-muted">
                        {{ $product->description ?: 'Belum ada rincian tambahan untuk produk ini.' }}
                    </p>
                </div>

                <div class="mt-7 border-t border-hairline pt-6">
                    <form
                        method="POST"
                        action="{{ url('/cart/'.$product->slug) }}"
                        data-loading-text="Menambahkan..."
                        class="space-y-4"
                    >
                        @csrf
                        <div>
                            <label for="quantity" class="mb-2 block text-sm font-semibold text-ink">Jumlah pesanan</label>
                            <div class="flex flex-wrap items-center gap-3">
                                <div data-qty-stepper class="inline-flex items-center rounded-lg border border-control bg-paper">
                                    <button
                                        type="button"
                                        data-qty-dec
                                        @disabled($product->stock < 1)
                                        aria-label="Kurangi jumlah"
                                        class="inline-flex size-11 items-center justify-center text-lg font-medium text-ink hover:bg-subtle disabled:opacity-40"
                                    >-</button>
                                    <input
                                        id="quantity"
                                        type="number"
                                        name="quantity"
                                        min="1"
                                        max="{{ max(1, min(100, $product->stock)) }}"
                                        value="1"
                                        required
                                        @disabled($product->stock < 1)
                                        class="h-11 w-16 border-x border-hairline bg-transparent text-center text-sm font-semibold tabular-nums text-ink focus:outline-none"
                                    >
                                    <button
                                        type="button"
                                        data-qty-inc
                                        @disabled($product->stock < 1)
                                        aria-label="Tambah jumlah"
                                        class="inline-flex size-11 items-center justify-center text-lg font-medium text-ink hover:bg-subtle disabled:opacity-40"
                                    >+</button>
                                </div>

                                <button type="submit" @disabled($product->stock < 1) class="btn-accent flex-1 sm:px-7">
                                    {{ $product->stock > 0 ? 'Tambah ke keranjang' : 'Stok habis' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <dl class="grid grid-cols-1 gap-4 rounded-xl border border-hairline bg-subtle p-5 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold text-ink">Pembayaran praktis</dt>
                    <dd class="mt-1 text-xs leading-5 text-subtle-muted">Mendukung QRIS, transfer Virtual Account, dan dompet digital tanpa kirim bukti manual.</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold text-ink">Jaminan stok</dt>
                    <dd class="mt-1 text-xs leading-5 text-subtle-muted">Stok langsung diamankan saat checkout dan otomatis kembali jika pesanan batal.</dd>
                </div>
            </dl>
        </div>
    </section>

    @if ($relatedProducts->isNotEmpty())
        <section data-reveal class="mt-14 border-t border-hairline pt-12">
            <div class="flex items-baseline justify-between gap-4">
                <h2 class="editorial-subtitle text-ink">Produk lain di {{ $product->category->name }}</h2>
                <a href="{{ url('/products?category='.$product->category->slug) }}" class="text-sm font-semibold text-accent hover:underline">
                    Lihat kategori
                </a>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($relatedProducts as $relatedProduct)
                    <x-product-card :product="$relatedProduct" />
                @endforeach
            </div>
        </section>
    @endif
</x-layout>

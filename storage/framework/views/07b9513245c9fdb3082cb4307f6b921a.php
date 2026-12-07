<?php
    $categories = $categories ?? collect([
        (object) ['id' => 1, 'name' => 'Elektronik', 'slug' => 'elektronik', 'description' => 'Perangkat elektronik untuk meja kerja dan rumah.', 'products_count' => 2],
        (object) ['id' => 2, 'name' => 'Fashion', 'slug' => 'fashion', 'description' => 'Tas, sepatu, dan pakaian santai sehari-hari.', 'products_count' => 2],
        (object) ['id' => 3, 'name' => 'Rumah & Dapur', 'slug' => 'rumah-dapur', 'description' => 'Botol minum, cangkir, dan perlengkapan rumah.', 'products_count' => 2],
        (object) ['id' => 4, 'name' => 'Olahraga', 'slug' => 'olahraga', 'description' => 'Alat olahraga ringan untuk latihan di rumah atau luar ruang.', 'products_count' => 2],
    ]);

    $catMap = $categories->keyBy('slug');

    $allProducts = collect([
        (object) ['id' => 1, 'name' => 'Headphone Studio', 'slug' => 'headphone-studio', 'sku' => 'TN-ELE-001', 'price' => 425000, 'stock' => 24, 'description' => 'Headphone nyaman dengan suara jernih untuk bekerja dan mendengarkan musik.', 'image_url' => null, 'category' => $catMap['elektronik']],
        (object) ['id' => 2, 'name' => 'Tumbler Stainless', 'slug' => 'tumbler-stainless', 'sku' => 'TN-RUM-001', 'price' => 129000, 'stock' => 40, 'description' => 'Tumbler stainless yang menahan suhu minuman panas maupun dingin lebih lama.', 'image_url' => null, 'category' => $catMap['rumah-dapur']],
        (object) ['id' => 3, 'name' => 'Sneakers Harian', 'slug' => 'sneakers-harian', 'sku' => 'TN-FAS-002', 'price' => 549000, 'stock' => 18, 'description' => 'Sepatu ringan dengan sol empuk yang nyaman dipakai jalan seharian.', 'image_url' => null, 'category' => $catMap['fashion']],
        (object) ['id' => 4, 'name' => 'Matras Yoga', 'slug' => 'matras-yoga', 'sku' => 'TN-OLA-001', 'price' => 279000, 'stock' => 22, 'description' => 'Matras tebal 6mm dengan permukaan tidak licin dan mudah digulung.', 'image_url' => null, 'category' => $catMap['olahraga']],
        (object) ['id' => 5, 'name' => 'Lampu Meja Minimalis', 'slug' => 'lampu-meja-minimalis', 'sku' => 'TN-ELE-002', 'price' => 185000, 'stock' => 35, 'description' => 'Lampu meja belajar dengan warna cahaya hangat yang tidak bikin mata cepat lelah.', 'image_url' => null, 'category' => $catMap['elektronik']],
        (object) ['id' => 6, 'name' => 'Totebag Kanvas', 'slug' => 'totebag-kanvas', 'sku' => 'TN-FAS-001', 'price' => 89000, 'stock' => 48, 'description' => 'Tas kanvas tebal muat laptop 14 inci dan buku catatan.', 'image_url' => null, 'category' => $catMap['fashion']],
        (object) ['id' => 7, 'name' => 'Set Cangkir Keramik', 'slug' => 'set-cangkir-keramik', 'sku' => 'TN-RUM-002', 'price' => 215000, 'stock' => 16, 'description' => 'Satu set isi dua cangkir keramik tebal untuk kopi atau teh.', 'image_url' => null, 'category' => $catMap['rumah-dapur']],
        (object) ['id' => 8, 'name' => 'Botol Lari', 'slug' => 'botol-lari', 'sku' => 'TN-OLA-002', 'price' => 99000, 'stock' => 0, 'description' => 'Botol minum ringan 650ml yang enak digenggam waktu lari pagi.', 'image_url' => null, 'category' => $catMap['olahraga']],
    ]);

    $search = isset($search) ? $search : trim((string) request('q', ''));
    $categorySlug = isset($categorySlug) ? $categorySlug : trim((string) request('category', ''));

    $products = $products ?? $allProducts->filter(function ($item) use ($search, $categorySlug) {
        $matchesCategory = $categorySlug === '' || $item->category->slug === $categorySlug;
        $needle = mb_strtolower($search);
        $matchesSearch = $needle === ''
            || str_contains(mb_strtolower($item->name), $needle)
            || str_contains(mb_strtolower($item->description), $needle)
            || str_contains(mb_strtolower($item->sku), $needle);

        return $matchesCategory && $matchesSearch;
    })->values();

    $isFiltered = $search !== '' || $categorySlug !== '';
    $activeCategory = $categorySlug !== '' ? $categories->firstWhere('slug', $categorySlug) : null;
    $pageItems = $products->values();
    $totalProducts = $pageItems->count();
    $heroLead = ! $isFiltered ? $pageItems->first() : null;
    $heroSecondary = ! $isFiltered ? $pageItems->slice(1, 2) : collect();
    $useVariedShowcase = ! $isFiltered && $pageItems->count() >= 5;
?>

<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => $isFiltered ? ($search !== '' ? 'Cari: '.$search : ($activeCategory?->name ?? 'Katalog produk')) : 'Belanja kebutuhan harian']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isFiltered ? ($search !== '' ? 'Cari: '.$search : ($activeCategory?->name ?? 'Katalog produk')) : 'Belanja kebutuhan harian')]); ?>
    <?php if(! $isFiltered): ?>
        <section class="grid gap-8 pb-14 lg:grid-cols-12 lg:items-stretch lg:gap-8 lg:pb-16">
            <div class="flex flex-col justify-between rounded-xl border border-hairline bg-surface p-6 sm:p-9 lg:col-span-7">
                <div>
                    <h1 class="editorial-display text-ink">
                        Belanja kebutuhan harian lebih praktis.
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-muted">
                        Temukan perlengkapan rumah, elektronik, pakaian, hingga alat olahraga dengan stok jelas dan pembayaran mudah.
                    </p>

                    <form method="GET" action="<?php echo e(url('/products')); ?>" class="mt-8">
                        <label for="storefront-search" class="mb-2 block text-sm font-semibold text-ink">
                            Cari produk
                        </label>
                        <div class="flex flex-col gap-2.5 sm:flex-row">
                            <input
                                id="storefront-search"
                                type="search"
                                name="q"
                                value="<?php echo e($search); ?>"
                                placeholder="Ketik nama barang atau kode SKU"
                                class="field-input flex-1"
                            >
                            <button type="submit" class="btn-accent shrink-0 sm:px-6">
                                Cari produk
                            </button>
                        </div>
                    </form>
                </div>

                <dl class="mt-10 grid grid-cols-2 gap-4 border-t border-hairline pt-6 sm:grid-cols-3">
                    <div>
                        <dt class="text-xs font-medium text-muted">Produk tersedia</dt>
                        <dd class="mt-1 font-display text-2xl font-bold tabular-nums text-ink"><?php echo e($totalProducts); ?> barang</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-muted">Kategori</dt>
                        <dd class="mt-1 font-display text-2xl font-bold tabular-nums text-ink"><?php echo e($categories->count()); ?> kategori</dd>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <dt class="text-xs font-medium text-muted">Pembayaran</dt>
                        <dd class="mt-1 font-display text-2xl font-bold text-ink">QRIS &amp; VA</dd>
                    </div>
                </dl>
            </div>

            <div class="flex flex-col justify-between rounded-xl border border-contrast-border bg-contrast p-6 text-on-contrast sm:p-7 lg:col-span-5">
                <?php if($heroLead): ?>
                    <div>
                        <div class="flex items-center justify-between gap-3 border-b border-contrast-border pb-4 text-xs">
                            <span class="font-semibold text-accent-contrast">Produk pilihan</span>
                            <span class="font-mono tabular-nums text-muted-contrast"><?php echo e($heroLead->sku ?: $heroLead->category->name); ?></span>
                        </div>

                        <a href="<?php echo e(url('/products/'.$heroLead->slug)); ?>" class="group mt-5 block">
                            <div class="aspect-[16/10] w-full overflow-hidden rounded-lg border border-contrast-border bg-contrast-subtle">
                                <?php if (isset($component)) { $__componentOriginal2efc1901b08529f2ba39d10a9533d9d9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2efc1901b08529f2ba39d10a9533d9d9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-placeholder','data' => ['product' => $heroLead,'inverted' => true,'compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-placeholder'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($heroLead),'inverted' => true,'compact' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2efc1901b08529f2ba39d10a9533d9d9)): ?>
<?php $attributes = $__attributesOriginal2efc1901b08529f2ba39d10a9533d9d9; ?>
<?php unset($__attributesOriginal2efc1901b08529f2ba39d10a9533d9d9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2efc1901b08529f2ba39d10a9533d9d9)): ?>
<?php $component = $__componentOriginal2efc1901b08529f2ba39d10a9533d9d9; ?>
<?php unset($__componentOriginal2efc1901b08529f2ba39d10a9533d9d9); ?>
<?php endif; ?>
                            </div>

                            <div class="mt-5 flex items-baseline justify-between gap-4">
                                <h2 class="font-display text-2xl font-bold tracking-tight text-on-contrast group-hover:text-accent-contrast">
                                    <?php echo e($heroLead->name); ?>

                                </h2>
                                <span class="shrink-0 font-display text-lg font-bold tabular-nums text-accent-contrast">
                                    Rp <?php echo e(number_format($heroLead->price, 0, ',', '.')); ?>

                                </span>
                            </div>

                            <?php if($heroLead->description): ?>
                                <p class="mt-2 text-sm leading-6 text-muted-contrast">
                                    <?php echo e(\Illuminate\Support\Str::limit($heroLead->description, 95)); ?>

                                </p>
                            <?php endif; ?>

                            <div class="mt-4 flex items-center justify-between gap-3">
                                <span class="text-xs tabular-nums text-muted-contrast">
                                    <?php echo e($heroLead->stock > 0 ? 'Stok '.$heroLead->stock.' unit' : 'Stok habis'); ?>

                                </span>
                                <span class="btn-accent-contrast min-h-10 px-4 text-xs">
                                    Lihat produk
                                </span>
                            </div>
                        </a>
                    </div>

                    <?php if($heroSecondary->isNotEmpty()): ?>
                        <div class="mt-6 border-t border-contrast-border pt-4">
                            <p class="text-xs font-medium text-muted-contrast">Barang lainnya</p>
                            <ul class="mt-2.5 divide-y divide-contrast-border">
                                <?php $__currentLoopData = $heroSecondary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quickItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li>
                                        <a href="<?php echo e(url('/products/'.$quickItem->slug)); ?>" class="flex min-h-11 items-center justify-between gap-3 py-2 text-sm transition hover:text-accent-contrast">
                                            <span class="truncate font-medium text-on-contrast"><?php echo e($quickItem->name); ?></span>
                                            <span class="shrink-0 font-mono text-xs font-semibold tabular-nums text-muted-contrast">
                                                Rp <?php echo e(number_format($quickItem->price, 0, ',', '.')); ?>

                                            </span>
                                        </a>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </section>

        <?php if($categories->isNotEmpty()): ?>
            <section data-reveal aria-labelledby="categories-heading" class="border-t border-hairline py-12 sm:py-14">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 id="categories-heading" class="editorial-title text-ink">Kategori produk</h2>
                        <p class="mt-1.5 text-sm text-muted">Pilih kategori supaya lebih cepat menemukan barang yang kamu cari.</p>
                    </div>
                    <a href="<?php echo e(url('/products')); ?>" class="inline-flex min-h-11 items-center text-sm font-semibold text-accent hover:underline">
                        Lihat semua produk
                    </a>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a
                            href="<?php echo e(url('/products?category='.$category->slug)); ?>"
                            class="card-interactive group flex flex-col justify-between rounded-xl border border-hairline bg-surface p-5 hover:border-accent"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-xs font-semibold tabular-nums text-muted">
                                    <?php echo e(str_pad((string) ($loop->index + 1), 2, '0', STR_PAD_LEFT)); ?>

                                </span>
                                <span class="rounded-sm bg-subtle px-2 py-0.5 text-xs font-semibold tabular-nums text-subtle-muted">
                                    <?php echo e($category->products_count); ?> produk
                                </span>
                            </div>

                            <div class="mt-6">
                                <h3 class="font-display text-xl font-bold tracking-tight text-ink group-hover:text-accent">
                                    <?php echo e($category->name); ?>

                                </h3>
                                <?php if($category->description): ?>
                                    <p class="mt-1.5 text-sm leading-6 text-muted">
                                        <?php echo e(\Illuminate\Support\Str::limit($category->description, 75)); ?>

                                    </p>
                                <?php endif; ?>
                            </div>

                            <span class="mt-5 inline-flex items-center text-xs font-semibold text-accent group-hover:underline">
                                Lihat kategori
                            </span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>
    <?php else: ?>
        <section class="rounded-xl border border-hairline bg-surface p-6 sm:p-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <h1 class="editorial-title text-ink">
                        <?php if($search !== ''): ?>
                            Hasil untuk "<?php echo e($search); ?>"
                        <?php elseif($activeCategory): ?>
                            <?php echo e($activeCategory->name); ?>

                        <?php else: ?>
                            Katalog produk
                        <?php endif; ?>
                    </h1>
                    <p class="mt-2 text-sm tabular-nums text-muted">
                        Ditemukan <?php echo e($totalProducts); ?> produk yang sesuai.
                    </p>
                </div>

                <form method="GET" action="<?php echo e(url('/products')); ?>" class="flex w-full flex-col gap-2.5 sm:flex-row lg:max-w-lg">
                    <?php if($categorySlug !== ''): ?>
                        <input type="hidden" name="category" value="<?php echo e($categorySlug); ?>">
                    <?php endif; ?>
                    <label for="catalog-search" class="sr-only">Cari produk di katalog</label>
                    <input
                        id="catalog-search"
                        type="search"
                        name="q"
                        value="<?php echo e($search); ?>"
                        placeholder="Cari nama produk atau SKU"
                        class="field-input flex-1"
                    >
                    <button type="submit" class="btn-accent shrink-0">Cari</button>
                    <a href="<?php echo e(url('/products')); ?>" class="btn-secondary shrink-0">Reset</a>
                </form>
            </div>

            <nav aria-label="Filter kategori produk" class="mt-6 flex flex-wrap items-center gap-2 border-t border-hairline pt-5">
                <a
                    href="<?php echo e(url('/products'.($search !== '' ? '?q='.urlencode($search) : ''))); ?>"
                    <?php if($categorySlug === ''): ?> aria-current="page" <?php endif; ?>
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                        'inline-flex min-h-11 items-center rounded-lg border px-4 text-sm font-medium transition',
                        'border-accent bg-accent font-semibold text-on-accent' => $categorySlug === '',
                        'border-hairline bg-paper text-ink hover:border-control hover:bg-subtle' => $categorySlug !== '',
                    ]); ?>"
                >Semua kategori</a>

                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ($selected = $categorySlug === $category->slug); ?>
                    <?php ($queryString = http_build_query(array_filter(['category' => $category->slug, 'q' => $search]))); ?>
                    <a
                        href="<?php echo e(url('/products?'.$queryString)); ?>"
                        <?php if($selected): ?> aria-current="page" <?php endif; ?>
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                            'inline-flex min-h-11 items-center gap-2 rounded-lg border px-4 text-sm font-medium transition',
                            'border-accent bg-accent font-semibold text-on-accent' => $selected,
                            'border-hairline bg-paper text-ink hover:border-control hover:bg-subtle' => ! $selected,
                        ]); ?>"
                    >
                        <span><?php echo e($category->name); ?></span>
                        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['font-mono text-xs tabular-nums', 'opacity-90' => $selected, 'text-muted' => ! $selected]); ?>"><?php echo e($category->products_count); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </section>
    <?php endif; ?>

    <section id="produk" data-reveal class="<?php echo \Illuminate\Support\Arr::toCssClasses(['pt-12 sm:pt-14', 'border-t border-hairline' => ! $isFiltered]); ?>">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="editorial-title text-ink">
                    <?php echo e($isFiltered ? 'Hasil pencarian' : 'Semua produk'); ?>

                </h2>
                <?php if(! $isFiltered): ?>
                    <p class="mt-1 text-sm text-muted">Stok dan harga diperbarui langsung dari toko.</p>
                <?php endif; ?>
            </div>
            <p class="text-sm font-medium tabular-nums text-muted"><?php echo e($totalProducts); ?> produk ditemukan</p>
        </div>

        <?php if($pageItems->isNotEmpty()): ?>
            <?php if($useVariedShowcase): ?>
                <div class="mt-7 grid gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-7">
                        <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $pageItems[0],'variant' => 'wide']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pageItems[0]),'variant' => 'wide']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                    </div>
                    <div class="lg:col-span-5">
                        <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $pageItems[1],'variant' => 'standard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pageItems[1]),'variant' => 'standard']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <?php $__currentLoopData = $pageItems->slice(2, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $galleryProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $galleryProduct,'variant' => 'standard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($galleryProduct),'variant' => 'standard']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <?php if($pageItems->count() > 5): ?>
                    <div class="mt-8 border-t border-hairline pt-7">
                        <div class="mb-4 flex items-baseline justify-between gap-4">
                            <h3 class="editorial-subtitle text-ink">Produk lainnya</h3>
                            <span class="text-xs tabular-nums text-muted"><?php echo e($pageItems->count() - 5); ?> barang lainnya</span>
                        </div>
                        <div class="divide-y divide-hairline overflow-hidden rounded-xl border border-hairline bg-surface">
                            <?php $__currentLoopData = $pageItems->slice(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $indexProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $indexProduct,'variant' => 'compact']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($indexProduct),'variant' => 'compact']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="mt-7 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    <?php $__currentLoopData = $pageItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if (isset($component)) { $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-card','data' => ['product' => $product,'variant' => 'standard','priority' => $isFiltered && $loop->first]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product),'variant' => 'standard','priority' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isFiltered && $loop->first)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $attributes = $__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__attributesOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a)): ?>
<?php $component = $__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a; ?>
<?php unset($__componentOriginal3fd2897c1d6a149cdb97b41db9ff827a); ?>
<?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="mt-7 rounded-xl border border-hairline bg-surface px-6 py-16 text-center">
                <h3 class="font-display text-2xl font-bold text-ink">Tidak ada produk yang cocok</h3>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">
                    <?php if($search !== ''): ?>
                        Kata kunci "<?php echo e($search); ?>" belum ditemukan. Coba kata kunci lain atau tampilkan semua produk.
                    <?php else: ?>
                        Belum ada produk aktif pada kategori yang dipilih.
                    <?php endif; ?>
                </p>
                <a href="<?php echo e(url('/products')); ?>" class="btn-primary mt-6">
                    Tampilkan semua produk
                </a>
            </div>
        <?php endif; ?>
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/storefront/index.blade.php ENDPATH**/ ?>
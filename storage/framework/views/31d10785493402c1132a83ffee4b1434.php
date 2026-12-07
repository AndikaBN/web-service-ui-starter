<?php
    $search = isset($search) ? $search : trim((string) request('q', ''));

    $allProducts = collect([
        (object) ['id' => 1, 'name' => 'Headphone Studio', 'slug' => 'headphone-studio', 'sku' => 'TN-ELE-001', 'price' => 425000, 'stock' => 24, 'is_active' => true, 'image_url' => null, 'category' => (object) ['name' => 'Elektronik']],
        (object) ['id' => 2, 'name' => 'Tumbler Stainless', 'slug' => 'tumbler-stainless', 'sku' => 'TN-RUM-001', 'price' => 129000, 'stock' => 40, 'is_active' => true, 'image_url' => null, 'category' => (object) ['name' => 'Rumah & Dapur']],
        (object) ['id' => 3, 'name' => 'Sneakers Harian', 'slug' => 'sneakers-harian', 'sku' => 'TN-FAS-002', 'price' => 549000, 'stock' => 18, 'is_active' => true, 'image_url' => null, 'category' => (object) ['name' => 'Fashion']],
        (object) ['id' => 4, 'name' => 'Matras Yoga', 'slug' => 'matras-yoga', 'sku' => 'TN-OLA-001', 'price' => 279000, 'stock' => 22, 'is_active' => true, 'image_url' => null, 'category' => (object) ['name' => 'Olahraga']],
        (object) ['id' => 5, 'name' => 'Lampu Meja Minimalis', 'slug' => 'lampu-meja-minimalis', 'sku' => 'TN-ELE-002', 'price' => 185000, 'stock' => 35, 'is_active' => true, 'image_url' => null, 'category' => (object) ['name' => 'Elektronik']],
        (object) ['id' => 6, 'name' => 'Totebag Kanvas', 'slug' => 'totebag-kanvas', 'sku' => 'TN-FAS-001', 'price' => 89000, 'stock' => 48, 'is_active' => true, 'image_url' => null, 'category' => (object) ['name' => 'Fashion']],
        (object) ['id' => 7, 'name' => 'Set Cangkir Keramik', 'slug' => 'set-cangkir-keramik', 'sku' => 'TN-RUM-002', 'price' => 215000, 'stock' => 16, 'is_active' => true, 'image_url' => null, 'category' => (object) ['name' => 'Rumah & Dapur']],
        (object) ['id' => 8, 'name' => 'Botol Lari', 'slug' => 'botol-lari', 'sku' => 'TN-OLA-002', 'price' => 99000, 'stock' => 0, 'is_active' => false, 'image_url' => null, 'category' => (object) ['name' => 'Olahraga']],
    ]);

    $products = $products ?? $allProducts->filter(function ($item) use ($search) {
        if ($search === '') {
            return true;
        }
        $needle = mb_strtolower($search);

        return str_contains(mb_strtolower($item->name), $needle) || str_contains(mb_strtolower($item->sku), $needle);
    })->values();
?>

<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => 'Produk toko']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Produk toko']); ?>
    <div class="flex flex-col gap-4 border-b border-hairline pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="editorial-title text-ink">Produk katalog</h1>
            <p class="mt-1.5 text-sm text-muted">Kelola harga, stok, foto, dan status tayang produk.</p>
        </div>
        <a href="<?php echo e(url('/admin/products/create')); ?>" class="btn-accent shrink-0">Tambah produk</a>
    </div>

    <form method="GET" action="<?php echo e(url('/admin/products')); ?>" class="mt-6 flex flex-col gap-2.5 sm:max-w-lg sm:flex-row sm:items-end">
        <div class="flex-1">
            <label for="admin-product-search" class="mb-1.5 block text-xs font-medium text-muted">Cari nama produk atau SKU</label>
            <input
                id="admin-product-search"
                type="search"
                name="q"
                value="<?php echo e($search); ?>"
                placeholder="Ketik nama produk atau SKU"
                class="field-input"
            >
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-primary shrink-0">Cari</button>
            <?php if($search !== ''): ?>
                <a href="<?php echo e(url('/admin/products')); ?>" class="btn-secondary shrink-0">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="mt-6 overflow-hidden rounded-xl border border-hairline bg-surface">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[48rem] text-left text-sm">
                <thead class="border-b border-hairline bg-subtle text-xs font-semibold text-subtle-muted">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Produk</th>
                        <th scope="col" class="px-5 py-3.5">Kategori</th>
                        <th scope="col" class="px-5 py-3.5">Harga</th>
                        <th scope="col" class="px-5 py-3.5">Stok</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-subtle/60">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-sm border border-hairline bg-subtle">
                                        <?php if(! empty($product->image_url)): ?>
                                            <img
                                                src="<?php echo e($product->image_url); ?>"
                                                alt=""
                                                width="48"
                                                height="48"
                                                loading="lazy"
                                                class="size-full object-cover"
                                            >
                                        <?php else: ?>
                                            <span class="text-[10px] font-medium text-subtle-muted">Kosong</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-ink"><?php echo e($product->name); ?></p>
                                        <p class="mt-0.5 font-mono text-xs text-muted"><?php echo e($product->sku ?: $product->slug); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-muted"><?php echo e($product->category->name); ?></td>
                            <td class="px-5 py-4 font-semibold tabular-nums text-ink">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></td>
                            <td class="px-5 py-4 tabular-nums text-ink"><?php echo e($product->stock); ?></td>
                            <td class="px-5 py-4">
                                <?php if($product->is_active): ?>
                                    <span class="inline-flex rounded-sm border border-success-border bg-success-bg px-2.5 py-0.5 text-xs font-semibold text-success-ink">Aktif</span>
                                <?php else: ?>
                                    <span class="inline-flex rounded-sm border border-hairline bg-subtle px-2.5 py-0.5 text-xs font-medium text-muted">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="<?php echo e(url('/admin/products/'.$product->id.'/edit')); ?>" class="inline-flex min-h-11 items-center rounded-md px-3 text-xs font-semibold text-accent hover:bg-accent-soft">
                                        Edit
                                    </a>
                                    <?php if($product->is_active): ?>
                                        <form
                                            method="POST"
                                            action="<?php echo e(url('/admin/products/'.$product->id)); ?>"
                                            data-confirm-title="Nonaktifkan produk?"
                                            data-confirm-message="Produk <?php echo e($product->name); ?> akan disembunyikan dari katalog, namun tetap tercatat di riwayat pesanan."
                                            data-confirm-action="Ya, nonaktifkan"
                                        >
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="inline-flex min-h-11 items-center rounded-md px-3 text-xs font-semibold text-danger-ink hover:bg-danger-bg">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <p class="font-medium text-ink">Tidak ada produk yang cocok</p>
                                <p class="mt-1 text-xs text-muted">
                                    <?php echo e($search !== '' ? 'Coba kata kunci lain atau tekan Reset untuk melihat semua produk.' : 'Tambahkan produk pertama agar katalog mulai terisi.'); ?>

                                </p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/admin/products/index.blade.php ENDPATH**/ ?>
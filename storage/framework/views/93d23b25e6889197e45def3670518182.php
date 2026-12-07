<?php
    $cartItems = $cartItems ?? collect([
        (object) [
            'id' => 1,
            'quantity' => 1,
            'product' => (object) [
                'name' => 'Headphone Studio',
                'slug' => 'headphone-studio',
                'sku' => 'TN-ELE-001',
                'price' => 425000,
                'image_url' => null,
                'category' => (object) ['name' => 'Elektronik', 'slug' => 'elektronik'],
            ],
        ],
        (object) [
            'id' => 2,
            'quantity' => 2,
            'product' => (object) [
                'name' => 'Tumbler Stainless',
                'slug' => 'tumbler-stainless',
                'sku' => 'TN-RUM-001',
                'price' => 129000,
                'image_url' => null,
                'category' => (object) ['name' => 'Rumah & Dapur', 'slug' => 'rumah-dapur'],
            ],
        ],
    ]);

    $subtotal = $subtotal ?? $cartItems->sum(fn ($item) => $item->product->price * $item->quantity);
    $total = $total ?? $subtotal;
?>

<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Keranjang belanja']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Keranjang belanja']); ?>
    <div class="mb-8 flex flex-col gap-3 border-b border-hairline pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="editorial-title text-ink">Keranjang belanja</h1>
            <p class="mt-1.5 text-sm text-muted">Periksa jumlah barang dan isi alamat pengiriman sebelum lanjut membayar.</p>
        </div>
        <a href="<?php echo e(url('/products')); ?>" class="inline-flex min-h-11 items-center text-sm font-semibold text-accent hover:underline">
            Tambah barang lagi
        </a>
    </div>

    <?php if($cartItems->isEmpty()): ?>
        <section class="rounded-xl border border-hairline bg-surface px-6 py-16 text-center">
            <h2 class="font-display text-2xl font-bold text-ink">Keranjang belanjamu masih kosong</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">
                Pilih produk dari katalog terlebih dahulu, lalu atur jumlah dan pengiriman dari halaman ini.
            </p>
            <a href="<?php echo e(url('/products')); ?>" class="btn-accent mt-6">
                Lihat produk
            </a>
        </section>
    <?php else: ?>
        <div class="grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_24rem]">
            <section aria-labelledby="cart-items-heading" class="min-w-0 rounded-xl border border-hairline bg-surface">
                <div class="flex items-baseline justify-between border-b border-hairline px-5 py-4 sm:px-6">
                    <h2 id="cart-items-heading" class="font-display text-lg font-bold text-ink">Daftar barang</h2>
                    <span class="rounded-sm bg-subtle px-2.5 py-1 font-mono text-xs font-semibold tabular-nums text-subtle-muted"><?php echo e($cartItems->sum('quantity')); ?> unit</span>
                </div>

                <ul class="divide-y divide-hairline">
                    <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:p-6">
                            <a href="<?php echo e(url('/products/'.$item->product->slug)); ?>" class="block size-24 shrink-0 overflow-hidden rounded-lg border border-hairline bg-subtle">
                                <?php if(! empty($item->product->image_url)): ?>
                                    <img
                                        src="<?php echo e($item->product->image_url); ?>"
                                        alt="<?php echo e($item->product->name); ?>"
                                        width="96"
                                        height="96"
                                        loading="lazy"
                                        class="size-full object-cover"
                                    >
                                <?php else: ?>
                                    <div class="flex size-full items-center justify-center p-2 text-center font-mono text-[10px] font-medium text-subtle-muted">
                                        <?php echo e($item->product->sku ?: 'Tanpa foto'); ?>

                                    </div>
                                <?php endif; ?>
                            </a>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-medium text-accent"><?php echo e($item->product->category->name); ?></p>
                                <a href="<?php echo e(url('/products/'.$item->product->slug)); ?>" class="mt-0.5 block font-display text-lg font-bold text-ink hover:text-accent hover:underline">
                                    <?php echo e($item->product->name); ?>

                                </a>
                                <p class="mt-1 text-sm tabular-nums text-muted">
                                    Rp <?php echo e(number_format($item->product->price, 0, ',', '.')); ?> per unit
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 sm:flex-col sm:items-end">
                                <form method="POST" action="<?php echo e(url('/cart/items/'.$item->id)); ?>" class="flex items-center gap-2">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <label class="sr-only" for="quantity-<?php echo e($item->id); ?>">Jumlah <?php echo e($item->product->name); ?></label>
                                    <div data-qty-stepper class="inline-flex items-center rounded-lg border border-control bg-paper">
                                        <button type="button" data-qty-dec aria-label="Kurangi jumlah <?php echo e($item->product->name); ?>" class="inline-flex size-11 items-center justify-center text-ink hover:bg-subtle">-</button>
                                        <input
                                            id="quantity-<?php echo e($item->id); ?>"
                                            type="number"
                                            name="quantity"
                                            min="1"
                                            max="100"
                                            value="<?php echo e($item->quantity); ?>"
                                            class="h-11 w-14 border-x border-hairline bg-transparent text-center text-sm font-semibold tabular-nums text-ink focus:outline-none"
                                        >
                                        <button type="button" data-qty-inc aria-label="Tambah jumlah <?php echo e($item->product->name); ?>" class="inline-flex size-11 items-center justify-center text-ink hover:bg-subtle">+</button>
                                    </div>
                                    <button type="submit" class="btn-secondary px-3.5 text-sm">Simpan</button>
                                </form>

                                <div class="flex items-center gap-4">
                                    <p class="text-sm font-bold tabular-nums text-ink">
                                        Rp <?php echo e(number_format($item->product->price * $item->quantity, 0, ',', '.')); ?>

                                    </p>
                                    <form method="POST" action="<?php echo e(url('/cart/items/'.$item->id)); ?>">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button
                                            type="submit"
                                            aria-label="Hapus <?php echo e($item->product->name); ?> dari keranjang"
                                            class="inline-flex min-h-11 items-center rounded-lg px-2.5 text-xs font-semibold text-danger-ink hover:bg-danger-bg"
                                        >Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </section>

            <aside class="min-w-0 space-y-6 lg:sticky lg:top-24">
                <section aria-labelledby="summary-heading" class="rounded-xl border border-contrast-border bg-contrast p-5 text-on-contrast sm:p-6">
                    <h2 id="summary-heading" class="font-display text-lg font-bold text-on-contrast">Ringkasan biaya</h2>
                    <dl class="mt-4 space-y-2.5 text-sm">
                        <div class="flex justify-between gap-4 text-muted-contrast">
                            <dt>Subtotal</dt>
                            <dd class="tabular-nums text-on-contrast">Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?></dd>
                        </div>
                        <div class="flex justify-between gap-4 border-t border-contrast-border pt-3.5 font-display text-xl font-bold text-on-contrast">
                            <dt>Total bayar</dt>
                            <dd class="tabular-nums">Rp <?php echo e(number_format($total, 0, ',', '.')); ?></dd>
                        </div>
                    </dl>
                </section>

                <section aria-labelledby="shipping-heading" class="rounded-xl border border-hairline bg-surface p-5 sm:p-6">
                    <h2 id="shipping-heading" class="font-display text-base font-bold text-ink">Alamat pengiriman</h2>
                    <form
                        method="POST"
                        action="<?php echo e(url('/checkout')); ?>"
                        data-loading-text="Menyiapkan pembayaran..."
                        class="mt-4 space-y-4"
                    >
                        <?php echo csrf_field(); ?>
                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-medium text-ink">Nama penerima <span class="text-accent" aria-hidden="true">*</span></label>
                            <input
                                id="name"
                                name="name"
                                value="<?php echo e(old('name', 'Raka Pratama')); ?>"
                                autocomplete="name"
                                required
                                class="field-input"
                            >
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Email <span class="text-accent" aria-hidden="true">*</span></label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="<?php echo e(old('email', 'raka@gmail.com')); ?>"
                                autocomplete="email"
                                required
                                class="field-input"
                            >
                        </div>

                        <div>
                            <label for="phone" class="mb-1.5 block text-sm font-medium text-ink">Nomor telepon <span class="text-accent" aria-hidden="true">*</span></label>
                            <input
                                id="phone"
                                type="tel"
                                name="phone"
                                value="<?php echo e(old('phone', '081917223344')); ?>"
                                autocomplete="tel"
                                placeholder="08xxxxxxxxxx"
                                required
                                class="field-input"
                            >
                        </div>

                        <div>
                            <label for="address" class="mb-1.5 block text-sm font-medium text-ink">Alamat lengkap <span class="text-accent" aria-hidden="true">*</span></label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                autocomplete="street-address"
                                required
                                class="field-input"
                            ><?php echo e(old('address', 'Jl. Ismail Marzuki No. 22, Cilinaya')); ?></textarea>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="city" class="mb-1.5 block text-sm font-medium text-ink">Kota <span class="text-accent" aria-hidden="true">*</span></label>
                                <input
                                    id="city"
                                    name="city"
                                    value="<?php echo e(old('city', 'Mataram')); ?>"
                                    autocomplete="address-level2"
                                    required
                                    class="field-input"
                                >
                            </div>
                            <div>
                                <label for="postal_code" class="mb-1.5 block text-sm font-medium text-ink">Kode pos <span class="text-accent" aria-hidden="true">*</span></label>
                                <input
                                    id="postal_code"
                                    name="postal_code"
                                    value="<?php echo e(old('postal_code', '83239')); ?>"
                                    autocomplete="postal-code"
                                    inputmode="numeric"
                                    required
                                    class="field-input"
                                >
                            </div>
                        </div>

                        <button type="submit" class="btn-accent w-full">
                            Buat pesanan dan lanjut bayar
                        </button>
                    </form>
                </section>
            </aside>
        </div>
    <?php endif; ?>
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
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/cart/index.blade.php ENDPATH**/ ?>
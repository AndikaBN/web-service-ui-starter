<?php
    $statusLabels = [
        'pending' => ['Menunggu bayar', 'border-warning-border bg-warning-bg text-warning-ink'],
        'paid' => ['Dibayar', 'border-success-border bg-success-bg text-success-ink'],
        'processing' => ['Diproses', 'border-success-border bg-success-bg text-success-ink'],
        'shipped' => ['Dikirim', 'border-success-border bg-success-bg text-success-ink'],
        'completed' => ['Selesai', 'border-success-border bg-success-bg text-success-ink'],
        'cancelled' => ['Dibatalkan', 'border-danger-border bg-danger-bg text-danger-ink'],
        'expired' => ['Kedaluwarsa', 'border-danger-border bg-danger-bg text-danger-ink'],
    ];

    $sampleOrders = collect([
        'TN261202094012K8P2M' => (object) [
            'order_number' => 'TN261202094012K8P2M',
            'status' => 'paid',
            'subtotal' => 683000,
            'total' => 683000,
            'created_label' => '02 Des 2026, 09:40',
            'paid_label' => '02 Des 2026, 09:43',
            'shipping_name' => 'Raka Pratama',
            'shipping_email' => 'raka@gmail.com',
            'shipping_phone' => '081917223344',
            'shipping_address' => 'Jl. Ismail Marzuki No. 22, Cilinaya',
            'shipping_city' => 'Mataram',
            'shipping_postal_code' => '83239',
            'payment' => (object) ['status' => 'paid', 'payment_type' => 'qris', 'redirect_url' => null],
            'items' => collect([
                (object) ['product_name' => 'Headphone Studio', 'quantity' => 1, 'unit_price' => 425000, 'line_total' => 425000],
                (object) ['product_name' => 'Tumbler Stainless', 'quantity' => 2, 'unit_price' => 129000, 'line_total' => 258000],
            ]),
        ],
        'TN261202101544R3V9Q' => (object) [
            'order_number' => 'TN261202101544R3V9Q',
            'status' => 'pending',
            'subtotal' => 185000,
            'total' => 185000,
            'created_label' => '02 Des 2026, 10:15',
            'paid_label' => null,
            'shipping_name' => 'Raka Pratama',
            'shipping_email' => 'raka@gmail.com',
            'shipping_phone' => '081917223344',
            'shipping_address' => 'Jl. Ismail Marzuki No. 22, Cilinaya',
            'shipping_city' => 'Mataram',
            'shipping_postal_code' => '83239',
            'payment' => (object) ['status' => 'pending', 'payment_type' => null, 'redirect_url' => url('/orders/TN261202094012K8P2M')],
            'items' => collect([
                (object) ['product_name' => 'Lampu Meja Minimalis', 'quantity' => 1, 'unit_price' => 185000, 'line_total' => 185000],
            ]),
        ],
        'TN261201162008L5N1W' => (object) [
            'order_number' => 'TN261201162008L5N1W',
            'status' => 'shipped',
            'subtotal' => 549000,
            'total' => 549000,
            'created_label' => '01 Des 2026, 16:20',
            'paid_label' => '01 Des 2026, 16:22',
            'shipping_name' => 'Nadia Putri',
            'shipping_email' => 'nadia@gmail.com',
            'shipping_phone' => '081805511223',
            'shipping_address' => 'Jl. Majapahit No. 10, Kekalik Jaya',
            'shipping_city' => 'Mataram',
            'shipping_postal_code' => '83115',
            'payment' => (object) ['status' => 'paid', 'payment_type' => 'bank_transfer', 'redirect_url' => null],
            'items' => collect([
                (object) ['product_name' => 'Sneakers Harian', 'quantity' => 1, 'unit_price' => 549000, 'line_total' => 549000],
            ]),
        ],
    ]);

    $requestedNumber = request()->route('order_number') ?? 'TN261202094012K8P2M';
    $order = $order ?? ($sampleOrders->get($requestedNumber) ?? $sampleOrders->first());
    [$statusText, $statusClass] = $statusLabels[$order->status] ?? [ucfirst($order->status), 'border-hairline bg-subtle text-ink'];
?>

<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Pesanan '.$order->order_number]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('Pesanan '.$order->order_number)]); ?>
    <div class="mb-6">
        <a href="<?php echo e(url('/orders')); ?>" class="inline-flex min-h-11 items-center text-sm font-semibold text-accent hover:underline">
            Kembali ke daftar pesanan
        </a>
    </div>

    <section class="overflow-hidden rounded-xl border border-hairline bg-surface">
        <header class="flex flex-col gap-4 border-b border-contrast-border bg-contrast px-5 py-6 text-on-contrast sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <div>
                <p class="text-xs font-medium text-muted-contrast">Ringkasan pesanan</p>
                <h1 class="mt-1 font-mono text-2xl font-bold tabular-nums text-on-contrast"><?php echo e($order->order_number); ?></h1>
                <p class="mt-1.5 text-sm text-muted-contrast">Dibuat <?php echo e($order->created_label); ?></p>
            </div>
            <span class="inline-flex w-fit items-center rounded-sm border px-3 py-1.5 text-xs font-semibold <?php echo e($statusClass); ?>">
                <?php echo e($statusText); ?>

            </span>
        </header>

        <div class="grid gap-10 p-5 sm:p-8 lg:grid-cols-[minmax(0,1fr)_21rem]">
            <div>
                <h2 class="font-display text-lg font-bold text-ink">Barang pesanan</h2>
                <ul class="mt-4 divide-y divide-hairline border-y border-hairline">
                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-baseline justify-between gap-4 py-4">
                            <div>
                                <p class="font-semibold text-ink"><?php echo e($item->product_name); ?></p>
                                <p class="mt-1 text-xs tabular-nums text-muted">
                                    <?php echo e($item->quantity); ?> unit x Rp <?php echo e(number_format($item->unit_price, 0, ',', '.')); ?>

                                </p>
                            </div>
                            <p class="shrink-0 text-sm font-bold tabular-nums text-ink">
                                Rp <?php echo e(number_format($item->line_total, 0, ',', '.')); ?>

                            </p>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>

                <div class="mt-8 rounded-xl border border-hairline bg-paper p-5">
                    <h2 class="text-sm font-semibold text-ink">Alamat pengiriman</h2>
                    <p class="mt-3 text-sm font-semibold text-ink"><?php echo e($order->shipping_name); ?></p>
                    <p class="mt-1 text-sm text-muted"><?php echo e($order->shipping_phone); ?> / <?php echo e($order->shipping_email); ?></p>
                    <p class="mt-2 text-sm leading-6 text-muted">
                        <?php echo e($order->shipping_address); ?><br>
                        <?php echo e($order->shipping_city); ?>, <?php echo e($order->shipping_postal_code); ?>

                    </p>
                </div>
            </div>

            <aside>
                <h2 class="font-display text-lg font-bold text-ink">Rincian pembayaran</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4 text-muted">
                        <dt>Subtotal</dt>
                        <dd class="tabular-nums text-ink">Rp <?php echo e(number_format($order->subtotal, 0, ',', '.')); ?></dd>
                    </div>
                    <div class="flex justify-between gap-4 border-t border-hairline pt-3 font-display text-lg font-bold text-ink">
                        <dt>Total</dt>
                        <dd class="tabular-nums">Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?></dd>
                    </div>
                </dl>

                <div class="mt-6 rounded-xl border border-hairline bg-paper p-4">
                    <p class="text-xs font-medium text-muted">Status pembayaran</p>
                    <p class="mt-1.5 text-sm font-semibold capitalize text-ink"><?php echo e($order->payment?->status ?? 'belum ada'); ?></p>
                    <?php if($order->payment?->payment_type): ?>
                        <p class="mt-1 text-xs text-muted">Metode: <?php echo e($order->payment->payment_type); ?></p>
                    <?php endif; ?>
                </div>

                <?php if($order->payment?->status === 'pending' && $order->payment?->redirect_url && ! $order->paid_label): ?>
                    <a href="<?php echo e($order->payment->redirect_url); ?>" class="btn-accent mt-5 w-full">
                        Bayar sekarang
                    </a>
                    <p class="mt-3 text-xs leading-5 text-muted">
                        Status pesanan otomatis diperbarui setelah pembayaran selesai.
                    </p>
                <?php elseif($order->paid_label): ?>
                    <div class="mt-5 rounded-lg border border-success-border bg-success-bg px-4 py-3 text-sm font-medium text-success-ink">
                        Pembayaran diterima <?php echo e($order->paid_label); ?>.
                    </div>
                <?php endif; ?>
            </aside>
        </div>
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
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/orders/show.blade.php ENDPATH**/ ?>
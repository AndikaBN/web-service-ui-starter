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

    $orders = $orders ?? collect([
        (object) [
            'order_number' => 'TN261202094012K8P2M',
            'status' => 'paid',
            'total' => 683000,
            'created_label' => '02 Des 2026, 09:40',
            'payment_status' => 'paid',
        ],
        (object) [
            'order_number' => 'TN261202101544R3V9Q',
            'status' => 'pending',
            'total' => 185000,
            'created_label' => '02 Des 2026, 10:15',
            'payment_status' => 'pending',
        ],
        (object) [
            'order_number' => 'TN261201162008L5N1W',
            'status' => 'shipped',
            'total' => 549000,
            'created_label' => '01 Des 2026, 16:20',
            'payment_status' => 'paid',
        ],
    ]);
?>

<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Pesanan saya']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pesanan saya']); ?>
    <div class="mb-8 flex flex-col gap-3 border-b border-hairline pb-6 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="editorial-title text-ink">Pesanan saya</h1>
            <p class="mt-1.5 text-sm text-muted">Cek status pembayaran dan pengiriman belanjaanmu di sini.</p>
        </div>
        <a href="<?php echo e(url('/products')); ?>" class="inline-flex min-h-11 items-center text-sm font-semibold text-accent hover:underline">
            Lihat produk lainnya
        </a>
    </div>

    <?php if($orders->isEmpty()): ?>
        <section class="rounded-xl border border-hairline bg-surface px-6 py-16 text-center">
            <h2 class="font-display text-2xl font-bold text-ink">Belum ada pesanan</h2>
            <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-muted">
                Pesanan yang sudah kamu buat dari halaman keranjang akan muncul di sini.
            </p>
            <a href="<?php echo e(url('/products')); ?>" class="btn-accent mt-6">
                Mulai belanja
            </a>
        </section>
    <?php else: ?>
        <div class="overflow-hidden rounded-xl border border-hairline bg-surface">
            <ul class="divide-y divide-hairline">
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ([$label, $badgeClass] = $statusLabels[$order->status] ?? [ucfirst($order->status), 'border-hairline bg-subtle text-ink']); ?>
                    <li>
                        <a
                            href="<?php echo e(url('/orders/'.$order->order_number)); ?>"
                            class="flex min-h-16 flex-col gap-3 px-5 py-4 transition hover:bg-subtle sm:flex-row sm:items-center sm:justify-between sm:px-6"
                        >
                            <div>
                                <p class="font-mono text-sm font-semibold tabular-nums text-ink"><?php echo e($order->order_number); ?></p>
                                <p class="mt-1 text-xs text-muted">
                                    <?php echo e($order->created_label); ?> / Pembayaran: <?php echo e($order->payment_status); ?>

                                </p>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-4 sm:justify-end">
                                <span class="inline-flex items-center rounded-sm border px-2.5 py-1 text-xs font-semibold <?php echo e($badgeClass); ?>">
                                    <?php echo e($label); ?>

                                </span>
                                <span class="text-sm font-semibold tabular-nums text-ink">
                                    Rp <?php echo e(number_format($order->total, 0, ',', '.')); ?>

                                </span>
                                <span class="text-xs font-semibold text-accent">Detail</span>
                            </div>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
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
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/orders/index.blade.php ENDPATH**/ ?>
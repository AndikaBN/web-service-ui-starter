<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => config('app.name', 'Toko Nusa'), 'wide' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['title' => config('app.name', 'Toko Nusa'), 'wide' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $brandName = config('app.name', 'Toko Nusa');
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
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
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <title><?php echo e($title); ?> | <?php echo e($brandName); ?></title>
</head>

<body class="flex min-h-dvh flex-col bg-paper text-ink">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <?php if (isset($component)) { $__componentOriginala591787d01fe92c5706972626cdf7231 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala591787d01fe92c5706972626cdf7231 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $attributes = $__attributesOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__attributesOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala591787d01fe92c5706972626cdf7231)): ?>
<?php $component = $__componentOriginala591787d01fe92c5706972626cdf7231; ?>
<?php unset($__componentOriginala591787d01fe92c5706972626cdf7231); ?>
<?php endif; ?>

    <main id="main-content" tabindex="-1" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['flex-1 pb-20 pt-8 sm:pt-12 focus:outline-none', 'page-shell-wide' => $wide, 'page-shell' => ! $wide]); ?>">
        <?php if (isset($component)) { $__componentOriginal5168fdb0c14fd91c6598264bc4be63f2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.flash','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flash'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2)): ?>
<?php $attributes = $__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2; ?>
<?php unset($__attributesOriginal5168fdb0c14fd91c6598264bc4be63f2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5168fdb0c14fd91c6598264bc4be63f2)): ?>
<?php $component = $__componentOriginal5168fdb0c14fd91c6598264bc4be63f2; ?>
<?php unset($__componentOriginal5168fdb0c14fd91c6598264bc4be63f2); ?>
<?php endif; ?>
        <?php echo e($slot); ?>

    </main>

    <footer class="border-t border-contrast-border bg-contrast text-on-contrast">
        <div class="<?php echo \Illuminate\Support\Arr::toCssClasses(['py-12 sm:py-14', 'page-shell-wide' => $wide, 'page-shell' => ! $wide]); ?>">
            <div class="grid gap-8 sm:grid-cols-12 sm:items-end">
                <div class="sm:col-span-6">
                    <a href="<?php echo e(url('/')); ?>" class="font-display text-3xl font-bold tracking-tight text-on-contrast hover:text-accent-contrast">
                        <?php echo e($brandName); ?>

                    </a>
                    <p class="mt-3 max-w-md text-sm leading-6 text-muted-contrast">
                        Toko kebutuhan harian untuk perlengkapan rumah, kerja, pakaian, dan olahraga.
                    </p>
                </div>

                <nav aria-label="Navigasi kaki halaman" class="flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium text-muted-contrast sm:col-span-6 sm:justify-end">
                    <a href="<?php echo e(url('/')); ?>" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Beranda</a>
                    <a href="<?php echo e(url('/products')); ?>" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Katalog produk</a>
                    <a href="<?php echo e(url('/cart')); ?>" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Keranjang</a>
                    <a href="<?php echo e(url('/orders')); ?>" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Pesanan saya</a>
                    <a href="<?php echo e(url('/login')); ?>" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Masuk</a>
                    <a href="<?php echo e(url('/register')); ?>" class="inline-flex min-h-11 items-center hover:text-on-contrast hover:underline">Daftar akun</a>
                </nav>
            </div>

            <div class="mt-10 flex flex-col gap-2 border-t border-contrast-border pt-6 text-xs text-muted-contrast sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; <?php echo e(now()->year); ?> <?php echo e($brandName); ?>.</p>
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
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/components/layout.blade.php ENDPATH**/ ?>
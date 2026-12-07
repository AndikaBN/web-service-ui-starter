<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product', 'variant' => 'standard', 'priority' => false]));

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

foreach (array_filter((['product', 'variant' => 'standard', 'priority' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $productUrl = url('/products/'.$product->slug);
    $imageUrl = ! empty($product->image_url) ? $product->image_url : null;
?>

<?php if($variant === 'wide'): ?>
    <article class="card-interactive group h-full overflow-hidden rounded-xl border border-hairline bg-surface hover:border-control">
        <a href="<?php echo e($productUrl); ?>" class="grid h-full sm:grid-cols-12">
            <div class="relative aspect-[4/3] overflow-hidden bg-subtle sm:col-span-6 sm:aspect-auto sm:min-h-[19rem]">
                <?php if($imageUrl): ?>
                    <img
                        src="<?php echo e($imageUrl); ?>"
                        alt="<?php echo e($product->name); ?>"
                        width="720"
                        height="540"
                        <?php if($priority): ?> fetchpriority="high" <?php else: ?> loading="lazy" <?php endif; ?>
                        decoding="async"
                        class="size-full object-cover transition duration-300 group-hover:scale-[1.03]"
                    >
                <?php else: ?>
                    <?php if (isset($component)) { $__componentOriginal2efc1901b08529f2ba39d10a9533d9d9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2efc1901b08529f2ba39d10a9533d9d9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-placeholder','data' => ['product' => $product]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-placeholder'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product)]); ?>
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
                <?php endif; ?>

                <?php if($product->stock < 1): ?>
                    <span class="absolute bottom-3 left-3 rounded-sm border border-danger-border bg-danger-bg px-2.5 py-1 text-xs font-semibold text-danger-ink">
                        Stok habis
                    </span>
                <?php endif; ?>
            </div>

            <div class="flex flex-col justify-between p-6 sm:col-span-6 sm:p-7">
                <div>
                    <div class="flex items-center justify-between gap-2 text-xs text-muted">
                        <span class="font-semibold text-accent"><?php echo e($product->category->name); ?></span>
                        <?php if($product->sku): ?>
                            <span class="font-mono tabular-nums"><?php echo e($product->sku); ?></span>
                        <?php endif; ?>
                    </div>

                    <h3 class="mt-3 font-display text-2xl font-bold leading-tight tracking-tight text-ink group-hover:text-accent">
                        <?php echo e($product->name); ?>

                    </h3>

                    <?php if($product->description): ?>
                        <p class="mt-3 text-sm leading-6 text-muted">
                            <?php echo e(\Illuminate\Support\Str::limit($product->description, 130)); ?>

                        </p>
                    <?php endif; ?>
                </div>

                <div class="mt-6 flex items-end justify-between gap-4 border-t border-hairline pt-4">
                    <div>
                        <p class="text-xl font-bold tabular-nums text-ink">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></p>
                        <p class="mt-0.5 text-xs tabular-nums text-muted"><?php echo e($product->stock > 0 ? 'Stok tersedia: '.$product->stock : 'Stok habis'); ?></p>
                    </div>
                    <span class="inline-flex min-h-10 items-center rounded-lg bg-subtle px-3.5 text-xs font-semibold text-ink transition group-hover:bg-accent group-hover:text-on-accent">
                        Lihat detail
                    </span>
                </div>
            </div>
        </a>
    </article>
<?php elseif($variant === 'compact'): ?>
    <article class="group bg-surface transition hover:bg-subtle/60">
        <a href="<?php echo e($productUrl); ?>" class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:px-6 sm:py-5">
            <div class="relative aspect-[4/3] w-full shrink-0 overflow-hidden rounded-lg border border-hairline bg-subtle sm:aspect-square sm:size-20">
                <?php if($imageUrl): ?>
                    <img
                        src="<?php echo e($imageUrl); ?>"
                        alt="<?php echo e($product->name); ?>"
                        width="160"
                        height="160"
                        loading="lazy"
                        decoding="async"
                        class="size-full object-cover transition duration-300 group-hover:scale-[1.04]"
                    >
                <?php else: ?>
                    <?php if (isset($component)) { $__componentOriginal2efc1901b08529f2ba39d10a9533d9d9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2efc1901b08529f2ba39d10a9533d9d9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-placeholder','data' => ['product' => $product,'thumbnail' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-placeholder'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product),'thumbnail' => true]); ?>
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
                <?php endif; ?>
            </div>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                    <span class="font-semibold text-accent"><?php echo e($product->category->name); ?></span>
                    <?php if($product->sku): ?>
                        <span aria-hidden="true">/</span>
                        <span class="font-mono tabular-nums"><?php echo e($product->sku); ?></span>
                    <?php endif; ?>
                </div>
                <h3 class="mt-1 font-display text-lg font-bold tracking-tight text-ink group-hover:text-accent">
                    <?php echo e($product->name); ?>

                </h3>
                <?php if($product->description): ?>
                    <p class="mt-0.5 line-clamp-1 text-sm text-muted">
                        <?php echo e(\Illuminate\Support\Str::limit($product->description, 110)); ?>

                    </p>
                <?php endif; ?>
            </div>

            <div class="flex items-center justify-between gap-5 border-t border-hairline pt-3 sm:shrink-0 sm:border-t-0 sm:pt-0">
                <div class="sm:text-right">
                    <p class="font-display text-lg font-bold tabular-nums text-ink">
                        Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?>

                    </p>
                    <p class="mt-0.5 text-xs tabular-nums text-muted">
                        <?php echo e($product->stock > 0 ? 'Stok '.$product->stock.' unit' : 'Stok habis'); ?>

                    </p>
                </div>
                <span class="inline-flex min-h-10 items-center rounded-lg border border-hairline bg-paper px-3.5 text-xs font-semibold text-ink transition group-hover:border-accent group-hover:bg-accent group-hover:text-on-accent">
                    Lihat
                </span>
            </div>
        </a>
    </article>
<?php else: ?>
    <article class="card-interactive group flex h-full flex-col overflow-hidden rounded-xl border border-hairline bg-surface hover:border-control">
        <a href="<?php echo e($productUrl); ?>" class="flex h-full flex-col">
            <div class="relative aspect-[4/3] w-full overflow-hidden border-b border-hairline bg-subtle">
                <?php if($imageUrl): ?>
                    <img
                        src="<?php echo e($imageUrl); ?>"
                        alt="<?php echo e($product->name); ?>"
                        width="640"
                        height="480"
                        <?php if($priority): ?> fetchpriority="high" <?php else: ?> loading="lazy" <?php endif; ?>
                        decoding="async"
                        class="size-full object-cover transition duration-300 group-hover:scale-[1.03]"
                    >
                <?php else: ?>
                    <?php if (isset($component)) { $__componentOriginal2efc1901b08529f2ba39d10a9533d9d9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2efc1901b08529f2ba39d10a9533d9d9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.product-placeholder','data' => ['product' => $product,'compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('product-placeholder'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['product' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($product),'compact' => true]); ?>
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
                <?php endif; ?>

                <?php if($product->stock < 1): ?>
                    <span class="absolute bottom-3 left-3 rounded-sm border border-danger-border bg-danger-bg px-2.5 py-1 text-xs font-semibold text-danger-ink">
                        Stok habis
                    </span>
                <?php endif; ?>
            </div>

            <div class="flex flex-1 flex-col p-5">
                <div class="flex items-baseline justify-between gap-2 text-xs text-muted">
                    <span class="truncate font-medium"><?php echo e($product->category->name); ?></span>
                    <?php if($product->sku): ?>
                        <span class="shrink-0 font-mono tabular-nums"><?php echo e($product->sku); ?></span>
                    <?php endif; ?>
                </div>

                <h3 class="mt-2 font-display text-lg font-bold leading-snug tracking-tight text-ink group-hover:text-accent">
                    <?php echo e($product->name); ?>

                </h3>

                <?php if($product->description): ?>
                    <p class="mt-1.5 line-clamp-2 text-sm leading-6 text-muted">
                        <?php echo e(\Illuminate\Support\Str::limit($product->description, 78)); ?>

                    </p>
                <?php endif; ?>

                <div class="mt-auto flex items-baseline justify-between gap-3 border-t border-hairline pt-4">
                    <p class="text-base font-bold tabular-nums text-ink">
                        Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?>

                    </p>
                    <span class="text-xs tabular-nums text-muted">
                        <?php echo e($product->stock > 0 ? 'Stok '.$product->stock : 'Habis'); ?>

                    </span>
                </div>
            </div>
        </a>
    </article>
<?php endif; ?>
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/components/product-card.blade.php ENDPATH**/ ?>
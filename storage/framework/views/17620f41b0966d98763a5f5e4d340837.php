<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['product', 'inverted' => false, 'compact' => false, 'thumbnail' => false]));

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

foreach (array_filter((['product', 'inverted' => false, 'compact' => false, 'thumbnail' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $slug = $product->category?->slug ?? '';
    $skuLabel = $product->sku ?: 'KATALOG';
?>

<?php if($thumbnail): ?>
    <div class="flex size-full flex-col items-center justify-center gap-1.5 bg-subtle p-2 text-ink">
        <div class="opacity-80" aria-hidden="true">
            <?php if($slug === 'elektronik'): ?>
                <svg class="size-9" viewBox="0 0 96 96" fill="none">
                    <path d="M22 52a26 26 0 0 1 52 0" stroke="currentColor" stroke-width="2.6" />
                    <rect x="16" y="48" width="12" height="24" rx="2" stroke="currentColor" stroke-width="2.6" />
                    <rect x="68" y="48" width="12" height="24" rx="2" stroke="currentColor" stroke-width="2.6" />
                </svg>
            <?php elseif($slug === 'fashion'): ?>
                <svg class="size-9" viewBox="0 0 96 96" fill="none">
                    <path d="M26 34h44l5 44H21l5-44Z" stroke="currentColor" stroke-width="2.6" />
                    <path d="M36 34v-7a12 12 0 0 1 24 0v7" stroke="currentColor" stroke-width="2.6" />
                </svg>
            <?php elseif($slug === 'rumah-dapur'): ?>
                <svg class="size-9" viewBox="0 0 96 96" fill="none">
                    <rect x="28" y="24" width="32" height="52" rx="3" stroke="currentColor" stroke-width="2.6" />
                    <path d="M60 34h9a7 7 0 0 1 0 18h-9" stroke="currentColor" stroke-width="2.6" />
                </svg>
            <?php elseif($slug === 'olahraga'): ?>
                <svg class="size-9" viewBox="0 0 96 96" fill="none">
                    <circle cx="34" cy="48" r="18" stroke="currentColor" stroke-width="2.6" />
                    <path d="M52 30h26v36H52" stroke="currentColor" stroke-width="2.6" />
                </svg>
            <?php else: ?>
                <svg class="size-9" viewBox="0 0 96 96" fill="none">
                    <rect x="20" y="22" width="56" height="52" rx="2" stroke="currentColor" stroke-width="2.6" />
                    <path d="M20 60 39 42l14 14 9-9 14 13" stroke="currentColor" stroke-width="2.6" />
                </svg>
            <?php endif; ?>
        </div>
        <span class="max-w-full truncate font-mono text-[10px] font-medium tabular-nums text-subtle-muted"><?php echo e($skuLabel); ?></span>
    </div>
<?php else: ?>
<div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
    'relative flex size-full flex-col justify-between overflow-hidden',
    'bg-contrast-subtle text-on-contrast' => $inverted,
    'bg-subtle text-ink' => ! $inverted,
    'p-4' => $compact,
    'p-5 sm:p-6' => ! $compact,
]); ?>">
    <div class="relative z-10 flex items-center justify-between gap-2">
        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'font-mono text-[11px] font-medium tabular-nums',
            'text-muted-contrast' => $inverted,
            'text-subtle-muted' => ! $inverted,
        ]); ?>"><?php echo e($skuLabel); ?></span>
        <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
            'rounded-sm border px-2 py-0.5 text-[11px] font-medium',
            'border-contrast-border text-muted-contrast' => $inverted,
            'border-hairline bg-surface/80 text-subtle-muted' => ! $inverted,
        ]); ?>"><?php echo e($product->category?->name ?? 'Produk'); ?></span>
    </div>

    <div class="relative z-10 my-auto flex items-center justify-center py-4" aria-hidden="true">
        <?php if($slug === 'elektronik'): ?>
            <svg class="<?php echo \Illuminate\Support\Arr::toCssClasses(['opacity-80', 'size-16' => $compact, 'size-24 sm:size-28' => ! $compact]); ?>" viewBox="0 0 96 96" fill="none">
                <path d="M22 52a26 26 0 0 1 52 0" stroke="currentColor" stroke-width="2" />
                <rect x="16" y="48" width="12" height="24" rx="2" stroke="currentColor" stroke-width="2" />
                <rect x="68" y="48" width="12" height="24" rx="2" stroke="currentColor" stroke-width="2" />
                <path d="M36 74h24" stroke="currentColor" stroke-width="2" />
            </svg>
        <?php elseif($slug === 'fashion'): ?>
            <svg class="<?php echo \Illuminate\Support\Arr::toCssClasses(['opacity-80', 'size-16' => $compact, 'size-24 sm:size-28' => ! $compact]); ?>" viewBox="0 0 96 96" fill="none">
                <path d="M26 34h44l5 44H21l5-44Z" stroke="currentColor" stroke-width="2" />
                <path d="M36 34v-7a12 12 0 0 1 24 0v7" stroke="currentColor" stroke-width="2" />
                <path d="M24 50h48" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4" />
            </svg>
        <?php elseif($slug === 'rumah-dapur'): ?>
            <svg class="<?php echo \Illuminate\Support\Arr::toCssClasses(['opacity-80', 'size-16' => $compact, 'size-24 sm:size-28' => ! $compact]); ?>" viewBox="0 0 96 96" fill="none">
                <rect x="28" y="24" width="32" height="52" rx="3" stroke="currentColor" stroke-width="2" />
                <path d="M60 34h9a7 7 0 0 1 0 18h-9" stroke="currentColor" stroke-width="2" />
                <path d="M28 38h32M36 24v-6h16v6" stroke="currentColor" stroke-width="1.8" />
            </svg>
        <?php elseif($slug === 'olahraga'): ?>
            <svg class="<?php echo \Illuminate\Support\Arr::toCssClasses(['opacity-80', 'size-16' => $compact, 'size-24 sm:size-28' => ! $compact]); ?>" viewBox="0 0 96 96" fill="none">
                <circle cx="34" cy="48" r="18" stroke="currentColor" stroke-width="2" />
                <circle cx="34" cy="48" r="7" stroke="currentColor" stroke-width="1.6" />
                <path d="M52 30h26v36H52" stroke="currentColor" stroke-width="2" />
                <path d="M58 42h14M58 54h14" stroke="currentColor" stroke-width="1.6" />
            </svg>
        <?php else: ?>
            <svg class="<?php echo \Illuminate\Support\Arr::toCssClasses(['opacity-80', 'size-16' => $compact, 'size-24 sm:size-28' => ! $compact]); ?>" viewBox="0 0 96 96" fill="none">
                <rect x="20" y="22" width="56" height="52" rx="2" stroke="currentColor" stroke-width="2" />
                <path d="M20 60 39 42l14 14 9-9 14 13" stroke="currentColor" stroke-width="2" />
                <circle cx="62" cy="36" r="4" stroke="currentColor" stroke-width="1.8" />
            </svg>
        <?php endif; ?>
    </div>

    <p class="<?php echo \Illuminate\Support\Arr::toCssClasses([
        'relative z-10 text-xs',
        'text-muted-contrast' => $inverted,
        'text-subtle-muted' => ! $inverted,
    ]); ?>">Foto belum diunggah</p>
</div>
<?php endif; ?>
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/components/product-placeholder.blade.php ENDPATH**/ ?>
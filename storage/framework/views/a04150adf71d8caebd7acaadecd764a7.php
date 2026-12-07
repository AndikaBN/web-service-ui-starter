<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['href' => '#', 'route' => null, 'active' => false]));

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

foreach (array_filter((['href' => '#', 'route' => null, 'active' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $resolvedHref = ($route && \Illuminate\Support\Facades\Route::has($route)) ? route($route) : $href;
    $isCurrent = is_bool($active) ? $active : request()->routeIs($active);
?>

<a
    href="<?php echo e($resolvedHref); ?>"
    <?php if($isCurrent): ?> aria-current="page" <?php endif; ?>
    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
        'relative inline-flex min-h-11 items-center whitespace-nowrap rounded-lg px-3.5 text-sm transition',
        'font-semibold text-ink bg-subtle lg:bg-transparent lg:after:absolute lg:after:inset-x-3.5 lg:after:bottom-1 lg:after:h-0.5 lg:after:bg-accent' => $isCurrent,
        'font-medium text-muted hover:bg-subtle hover:text-ink' => ! $isCurrent,
    ]); ?>"
>
    <?php echo e($slot); ?>

</a>
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/components/navlink.blade.php ENDPATH**/ ?>
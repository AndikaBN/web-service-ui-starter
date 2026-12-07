<?php if(session('success')): ?>
    <div role="status" aria-live="polite" class="mb-6 flex items-start gap-3 rounded-md border border-success-border bg-success-bg px-4 py-3.5 text-sm text-success-ink">
        <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
            <path d="m4.5 10.5 3.5 3.5 7.5-8" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" />
        </svg>
        <p class="font-medium"><?php echo e(session('success')); ?></p>
    </div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div
        role="alert"
        tabindex="-1"
        data-error-summary
        aria-labelledby="error-summary-heading"
        class="mb-6 rounded-md border border-danger-border bg-danger-bg px-4 py-4 text-sm text-danger-ink"
    >
        <div class="flex items-start gap-3">
            <svg class="mt-0.5 size-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                <circle cx="10" cy="10" r="7.5" stroke="currentColor" stroke-width="1.6" />
                <path d="M10 6.5v4.5M10 13.75v.25" stroke="currentColor" stroke-width="1.8" stroke-linecap="square" />
            </svg>
            <div class="min-w-0 flex-1">
                <p id="error-summary-heading" class="font-semibold">Periksa kembali isian berikut:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    <?php $__currentLoopData = $errors->getMessages(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $messages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <a href="#<?php echo e($field); ?>" class="underline decoration-current/50 underline-offset-2 hover:decoration-current">
                                    <?php echo e($error); ?>

                                </a>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/components/flash.blade.php ENDPATH**/ ?>
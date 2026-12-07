<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Masuk ke akun']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Masuk ke akun']); ?>
    <section class="mx-auto grid max-w-4xl gap-6 md:grid-cols-12 md:items-stretch">
        <div class="rounded-xl border border-hairline bg-surface p-6 sm:p-9 md:col-span-7">
            <h1 class="editorial-title text-ink">Masuk ke akun</h1>
            <p class="mt-2 text-sm leading-6 text-muted">
                Masukkan email dan kata sandi untuk membuka keranjang belanja dan pesananmu.
            </p>

            <form method="POST" action="<?php echo e(url('/login')); ?>" data-loading-text="Memeriksa akun..." class="mt-7 space-y-5">
                <?php echo csrf_field(); ?>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="<?php echo e(old('email')); ?>"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                        autofocus
                        class="field-input"
                    >
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-2">
                        <label for="password" class="block text-sm font-medium text-ink">Kata sandi</label>
                        <button
                            type="button"
                            data-password-toggle
                            aria-controls="password"
                            aria-pressed="false"
                            class="inline-flex min-h-8 items-center rounded-sm px-2 text-xs font-semibold text-accent hover:underline"
                        >Tampilkan</button>
                    </div>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        required
                        class="field-input"
                    >
                </div>

                <label class="inline-flex min-h-11 items-center gap-2.5 text-sm text-ink">
                    <input type="checkbox" name="remember" value="1" class="size-4 rounded-sm border-control accent-accent">
                    <span>Tetap masuk di perangkat ini</span>
                </label>

                <button type="submit" class="btn-accent w-full">
                    Masuk ke akun
                </button>
            </form>

            <p class="mt-6 border-t border-hairline pt-5 text-sm text-muted">
                Belum punya akun?
                <a href="<?php echo e(url('/register')); ?>" class="font-semibold text-accent hover:underline">Daftar sekarang</a>
            </p>
        </div>

        <aside class="flex flex-col justify-between rounded-xl border border-contrast-border bg-contrast p-6 text-on-contrast sm:p-9 md:col-span-5">
            <div>
                <p class="font-mono text-xs font-semibold text-accent-contrast"><?php echo e(config('app.name', 'Toko Nusa')); ?></p>
                <h2 class="mt-3 font-display text-2xl font-bold leading-tight text-on-contrast">Belanja lebih mudah dengan akun.</h2>
                <p class="mt-4 text-sm leading-6 text-muted-contrast">
                    Barang yang sudah kamu masukkan ke keranjang tetap tersimpan, dan status pengiriman pesanan bisa dicek kapan saja dari halaman pesanan.
                </p>
            </div>
            <p class="mt-8 border-t border-contrast-border pt-4 text-xs text-muted-contrast">Butuh akun baru? Daftar gratis lewat tautan di samping.</p>
        </aside>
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
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/auth/login.blade.php ENDPATH**/ ?>
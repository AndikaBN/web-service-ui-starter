<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Buat akun']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Buat akun']); ?>
    <section class="mx-auto grid max-w-4xl gap-6 md:grid-cols-12 md:items-stretch">
        <div class="rounded-xl border border-hairline bg-surface p-6 sm:p-9 md:col-span-8">
            <h1 class="editorial-title text-ink">Buat akun baru</h1>
            <p class="mt-2 text-sm leading-6 text-muted">
                Isi data singkat di bawah ini untuk mulai berbelanja.
            </p>

            <form method="POST" action="<?php echo e(url('/register')); ?>" data-loading-text="Membuat akun..." class="mt-7 grid gap-5 sm:grid-cols-2">
                <?php echo csrf_field(); ?>

                <div class="sm:col-span-2">
                    <label for="name" class="mb-1.5 block text-sm font-medium text-ink">Nama lengkap</label>
                    <input
                        id="name"
                        name="name"
                        value="<?php echo e(old('name')); ?>"
                        placeholder="Nama penerima pesanan"
                        autocomplete="name"
                        required
                        class="field-input"
                    >
                </div>

                <div class="sm:col-span-2">
                    <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="<?php echo e(old('email')); ?>"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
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
                        autocomplete="new-password"
                        required
                        aria-describedby="password-help"
                        class="field-input"
                    >
                    <p id="password-help" class="mt-1.5 text-xs text-muted">Minimal 8 karakter.</p>
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-2">
                        <label for="password_confirmation" class="block text-sm font-medium text-ink">Ulangi kata sandi</label>
                        <button
                            type="button"
                            data-password-toggle
                            aria-controls="password_confirmation"
                            aria-pressed="false"
                            class="inline-flex min-h-8 items-center rounded-sm px-2 text-xs font-semibold text-accent hover:underline"
                        >Tampilkan</button>
                    </div>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                        class="field-input"
                    >
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="btn-accent w-full">
                        Daftar sekarang
                    </button>
                </div>
            </form>

            <p class="mt-6 border-t border-hairline pt-5 text-sm text-muted">
                Sudah punya akun?
                <a href="<?php echo e(url('/login')); ?>" class="font-semibold text-accent hover:underline">Masuk di sini</a>
            </p>
        </div>

        <aside class="flex flex-col justify-between rounded-xl border border-contrast-border bg-contrast p-6 text-on-contrast sm:p-8 md:col-span-4">
            <div>
                <p class="font-mono text-xs font-semibold text-accent-contrast">Pelanggan <?php echo e(config('app.name', 'Toko Nusa')); ?></p>
                <h2 class="mt-3 font-display text-xl font-bold text-on-contrast">Langsung bisa belanja</h2>
                <p class="mt-3 text-sm leading-6 text-muted-contrast">
                    Setelah daftar, kamu bisa langsung pilih barang, atur alamat pengiriman, dan bayar pesananmu.
                </p>
            </div>
            <p class="mt-8 border-t border-contrast-border pt-4 text-xs text-muted-contrast">Email dipakai untuk informasi pesanan di <?php echo e(config('app.name', 'Toko Nusa')); ?>.</p>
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
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/auth/register.blade.php ENDPATH**/ ?>
<?php
    $sampleCategories = collect([
        1 => (object) ['id' => 1, 'exists' => true, 'name' => 'Elektronik', 'description' => 'Perangkat elektronik untuk kebutuhan harian.', 'is_active' => true],
        2 => (object) ['id' => 2, 'exists' => true, 'name' => 'Fashion', 'description' => 'Pakaian dan aksesori pilihan.', 'is_active' => true],
        3 => (object) ['id' => 3, 'exists' => true, 'name' => 'Rumah & Dapur', 'description' => 'Perlengkapan nyaman untuk rumah.', 'is_active' => true],
        4 => (object) ['id' => 4, 'exists' => true, 'name' => 'Olahraga', 'description' => 'Perlengkapan untuk tetap aktif.', 'is_active' => true],
    ]);

    $editId = request()->route('id');
    $category = $category ?? ($editId ? ($sampleCategories->get((int) $editId) ?? $sampleCategories->first()) : (object) [
        'id' => null,
        'exists' => false,
        'name' => '',
        'description' => '',
        'is_active' => true,
    ]);
    $isEdit = (bool) ($category->exists ?? false);
?>

<?php if (isset($component)) { $__componentOriginale0f1cdd055772eb1d4a99981c240763e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale0f1cdd055772eb1d4a99981c240763e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.admin-layout','data' => ['title' => $isEdit ? 'Edit kategori' : 'Tambah kategori']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isEdit ? 'Edit kategori' : 'Tambah kategori')]); ?>
    <div class="border-b border-hairline pb-6">
        <a href="<?php echo e(url('/admin/categories')); ?>" class="inline-flex min-h-11 items-center text-sm font-semibold text-accent hover:underline">
            Kembali ke daftar kategori
        </a>
        <h1 class="editorial-title mt-2 text-ink"><?php echo e($isEdit ? 'Edit kategori' : 'Tambah kategori baru'); ?></h1>
        <p class="mt-1.5 text-sm text-muted">Nama dan keterangan singkat kategori barang di toko.</p>
    </div>

    <form
        method="POST"
        action="<?php echo e($isEdit ? url('/admin/categories/'.$category->id) : url('/admin/categories')); ?>"
        data-loading-text="Menyimpan kategori..."
        class="mt-6 max-w-2xl rounded-xl border border-hairline bg-surface p-6 sm:p-8"
    >
        <?php echo csrf_field(); ?>
        <?php if($isEdit): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <div class="space-y-5">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-ink">Nama kategori <span class="text-accent" aria-hidden="true">*</span></label>
                <input
                    id="name"
                    name="name"
                    value="<?php echo e(old('name', $category->name)); ?>"
                    required
                    class="field-input"
                >
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="field-input"
                ><?php echo e(old('description', $category->description)); ?></textarea>
            </div>

            <?php if($isEdit): ?>
                <label class="inline-flex min-h-11 items-center gap-3 text-sm font-medium text-ink">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        <?php if(old('is_active', $category->is_active)): echo 'checked'; endif; ?>
                        class="size-4 rounded-sm border-control accent-accent"
                    >
                    <span>Kategori aktif dan tampil di toko</span>
                </label>
            <?php endif; ?>

            <div class="flex flex-wrap gap-3 border-t border-hairline pt-6">
                <button type="submit" class="btn-accent">Simpan kategori</button>
                <a href="<?php echo e(url('/admin/categories')); ?>" class="btn-secondary">Batal</a>
            </div>
        </div>
    </form>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $attributes = $__attributesOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__attributesOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale0f1cdd055772eb1d4a99981c240763e)): ?>
<?php $component = $__componentOriginale0f1cdd055772eb1d4a99981c240763e; ?>
<?php unset($__componentOriginale0f1cdd055772eb1d4a99981c240763e); ?>
<?php endif; ?>
<?php /**PATH /Users/andikabintang/Documents/Developer/Project/web-service-ui-starter/resources/views/admin/categories/form.blade.php ENDPATH**/ ?>